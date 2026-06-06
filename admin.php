<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");


$total_devices = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM devices"))['count'];
$total_maintenance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM maintenance"))['count'];
$total_energy = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(energy_value) as total FROM energy"))['total'];
$total_energy = $total_energy ? $total_energy : 0;
$emission = [];

$energy_cutoff = 50000;

$warning_devices_query = mysqli_query($conn, "
    SELECT devices.device_name, SUM(energy.energy_value) as total_energy
    FROM energy
    JOIN devices ON devices.id = energy.device_id
    GROUP BY devices.device_name
    HAVING total_energy >= $energy_cutoff
");

$warning_devices = [];

while($row = mysqli_fetch_assoc($warning_devices_query)){
    $warning_devices[] = $row;
}

$working_devices = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as count FROM devices WHERE status='working'
"))['count'];

$maintenance_devices = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as count FROM devices WHERE status='maintenance'
"))['count'];

$inoperative_devices = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as count FROM devices WHERE status='Inoperative'
"))['count'];

$total_emission = $total_energy * 0.71;

$energy_data = mysqli_query($conn, "
    SELECT devices.device_name, 
           SUM(energy.total_hours) as total_hours, 
           SUM(energy.energy_value) as total_energy
    FROM energy 
    JOIN devices ON devices.id = energy.device_id 
    GROUP BY devices.device_name
");



$labels = [];
$hours_data = [];
$energy_values = [];

while($row = mysqli_fetch_assoc($energy_data)){
    $labels[] = $row['device_name'];
    $hours_data[] = $row['total_hours'] ? $row['total_hours'] : 0;
    $energy_values[] = $row['total_energy'] ? $row['total_energy'] : 0;
    $emission[] = ($row['total_energy'] ?? 0) * 0.71;
}
$daily_data = mysqli_query($conn, "
    SELECT date, SUM(energy_value) as total_energy
    FROM energy
    GROUP BY date
    ORDER BY date ASC
");

$peak_query = mysqli_query($conn, "
    SELECT date, SUM(energy_value) as total_energy
    FROM energy
    GROUP BY date
    ORDER BY total_energy DESC
    LIMIT 1
");

$daily_data = mysqli_query($conn, "
    SELECT DAYNAME(date) as day_name, SUM(energy_value) as total_energy
    FROM energy
    GROUP BY DAYNAME(date)
");

$days_map = [];

while($row = mysqli_fetch_assoc($daily_data)){
    $day = $row['day_name'];
    $energy = $row['total_energy'] ?? 0;

    $days_map[$day] = $energy;
}


$order = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

$days = [];
$values = [];

foreach($order as $d){
    if(isset($days_map[$d])){
        $days[] = $d;
        $values[] = $days_map[$d];
    }
}


$peak_value = max($values);
$peak_index = array_search($peak_value, $values);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Admin-dashboard</title>

   
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
<?php include 'admin_sidebar.php'; ?>
</div>
<div class="main">

    <div class="header-bar">
        <h1>Dashboard</h1>

        <div class="notification" onclick="toggleDropdown()">
            <i class="fa-solid fa-bell"></i>

            <?php if(count($warning_devices) > 0): ?>
                <span class="badge"><?= count($warning_devices) ?></span>
            <?php endif; ?>

            <div id="dropdown" class="dropdown">
                <?php if(count($warning_devices) > 0): ?>
                    
                    <?php foreach($warning_devices as $device): ?>
                        <div class="item">
                            ⚠️ <?= htmlspecialchars($device['device_name']) ?>  
                            <small>(<?= $device['total_energy'] ?> kWh)</small>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <div class="item">✔ No devices exceeded limit</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <h3><?= $total_devices ?></h3>
            <p>Total Devices</p>
        </div>

        <div class="card">
            <h3><?= $total_maintenance ?></h3>
            <p>Maintenance Records</p>
        </div>

        <div class="card">
            <h3><?= $total_energy ?></h3>
            <p>Total Energy (kWh)</p>
        </div>
        <div class="card">
            <h3><?= round($total_emission, 2) ?></h3>
            <p>CO2 Emission (co2/kwh)</p>
        </div>
        <div class="card">
            <h3><?= $working_devices ?></h3>
            <p>Working Devices </p>
        </div>

        <div class="card">
            <h3><?= $maintenance_devices ?></h3>
            <p>Under Maintenance </p>
        </div>

        <div class="card">
            <h3><?= $inoperative_devices ?></h3>
            <p>Inoperative Devices </p>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-container">
        <canvas id="energyChart1"></canvas>
        <canvas id="energyChart2"></canvas>
        <canvas id="energyChart3"></canvas>
        <canvas id="energyChart4"></canvas>
    </div>

</div>

<script>
const ctx1 = document.getElementById('energyChart1');

new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Working Hours',
                data: <?= json_encode($hours_data) ?>,
                backgroundColor: 'rgba(65, 121, 136, 0.7)'
            },
            {
                label: 'Energy (kWh)',
                data: <?= json_encode($energy_values) ?>,
                backgroundColor: 'rgba(117, 172, 188, 0.7)'
            },
            {
                label: 'Emissions (CO2)',
                data: <?= json_encode($emission) ?>,
                backgroundColor: 'rgba(9, 150, 245, 0.2)'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const ctx2 = document.getElementById('energyChart2');

new Chart(ctx2, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Usage Hours',
                data: <?= json_encode($hours_data) ?>,
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Hours'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Time'
                }
            }
        }
    }
});

const ctx3 = document.getElementById('energyChart3');

new Chart(ctx3, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>, 
        datasets: [
            {
                label: 'CO2 Emissions',
                data: <?= json_encode($emission) ?>,
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                fill: false,
                tension: 0.3,
                pointRadius: 6,
                pointHoverRadius: 8
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'CO2 Emissions'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Devices'
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `Device: ${context.label} | CO2: ${context.parsed.y}`;
                    }
                }
            }
        }
    }
});
const peakIndex = <?= $peak_index ?>;

const peakColors = <?= json_encode($values) ?>.map((val, index) => {
    return index === peakIndex 
        ? 'rgba(255, 99, 132, 0.9)' 
        : 'rgba(75, 192, 192, 0.5)';
});

const ctx4 = document.getElementById('energyChart4');

new Chart(ctx4, {
    type: 'bar',
    data: {
        labels: <?= json_encode($days) ?>,
        datasets: [{
            label: 'Daily Energy Usage (kWh)',
            data: <?= json_encode($values) ?>,
            backgroundColor: peakColors,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' kWh';
                    }
                }
            }
        }
    }
});
</script>
<script>
function toggleDropdown() {
    const dropdown = document.getElementById("dropdown");

    dropdown.style.display = 
        dropdown.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function(event) {
    const notif = document.querySelector(".notification");
    const dropdown = document.getElementById("dropdown");

    if (!notif.contains(event.target)) {
        dropdown.style.display = "none";
    }
});
</script>
</body>
</html>