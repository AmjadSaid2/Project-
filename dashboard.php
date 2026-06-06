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
    SELECT DAYNAME(date) as day_name, SUM(energy_value) as total_energy
    FROM energy
    GROUP BY DAYNAME(date)
");

$day_labels = [];
$day_values = [];


$order = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

$temp = [];

while($row = mysqli_fetch_assoc($daily_data)){
    $temp[$row['day_name']] = $row['total_energy'] ?? 0;
}


foreach($order as $day){
    if(isset($temp[$day])){
        $day_labels[] = $day;
        $day_values[] = $temp[$day];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Technician-Dashboard</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">        
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<br>
<div class="sidebar">
<?php include 'sidebar.php'; ?>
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
    </div>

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
                label: 'Energy (kWh)',
                data: <?= json_encode($energy_values) ?>,
                backgroundColor: 'rgba(85, 169, 188, 0.7)'
            },
            {
                label: 'Emissions (CO2)',
                data: <?= json_encode($emission) ?>,
                backgroundColor: 'rgba(235, 54, 78, 0.2)'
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
                label: 'Working Hours',
                data: <?= json_encode($hours_data) ?>,
                backgroundColor: 'rgba(126, 193, 237, 0.7)'
            },
            {
                label: 'Energy (kWh)',
                data: <?= json_encode($energy_values) ?>,
                backgroundColor: 'rgba(19, 123, 133, 0.7)'
            },

        ]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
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
const ctx4 = document.getElementById('energyChart4');

new Chart(ctx4, {
    type: 'line',
    data: {
        labels: <?= json_encode($day_labels) ?>,
        datasets: [
            {
                label: 'Daily Energy Usage (kWh)',
                data: <?= json_encode($day_values) ?>,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.3,
                pointRadius: 5
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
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