<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$devices = mysqli_query($conn, "
    SELECT energy.*, devices.device_name 
    FROM energy 
    JOIN devices ON energy.device_id = devices.id
");

if(isset($_POST['add_energy'])){
    $device_id = $_POST['device_id'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $date = $_POST['date'];

    $start = strtotime($start_time);
    $end = strtotime($end_time);

    if($end < $start){
        $end += 24 * 60 * 60;
    }

    $total_hours = ($end - $start) / 3600;

    $device = mysqli_fetch_assoc(mysqli_query($conn, "SELECT power FROM devices WHERE id = '$device_id'"));
    $power = $device['power'];

    $energy_value = $total_hours * $power;
    $emission = $energy_value * 0.71;

    mysqli_query($conn, "INSERT INTO energy (device_id, start_time, end_time, date, total_hours, energy_value, emission) 
                         VALUES ('$device_id','$start_time','$end_time','$date','$total_hours','$energy_value', '$emission')");

    header("Location: energy.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculate Energy</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  

</head>
<body>

<div class="sidebar">
<?php include 'sidebar.php'; ?>
</div>

<div class="main">
    <h1>Calculate Devices Energy</h1>
    <br><br>

    <button onclick="openModal()" class="add-btn">
        <i class="fa fa-plus"></i> Enter device working hours 
    </button>

    
    <div id="energyModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>

            <form method="POST" class="popup-form">
                <select name="device_id" required>
                    <?php
                    $devices3 = mysqli_query($conn, "SELECT * FROM devices");
                    while($d = mysqli_fetch_assoc($devices3)){
                        echo "<option value='{$d['id']}'>{$d['device_name']}</option>";
                    }
                    ?>
                </select>

                <input type="date" name="date" required>
                <input type="time" name="start_time" required>
                <input type="time" name="end_time" required>

                <button name="add_energy">Save</button>
            </form>
        </div>
    </div>


    <div class="cards-container">
        <?php while($row = mysqli_fetch_assoc($devices)) { ?>

        <div class="card">
            <h3><?= $row['device_name'] ?></h3>

            <div class="info">Start: <span class="value"><?= $row['start_time'] ?></span></div>
            <div class="info">End: <span class="value"><?= $row['end_time'] ?></span></div>
            <div class="info">Date: <span class="value"><?= $row['date'] ?></span></div>
            <div class="info">Hours: <span class="value"><?= $row['total_hours'] ?></span></div>
            <div class="info">Energy(kwh): <span class="value"><?= $row['energy_value'] ?></span></div>
            <div class="info">Emission(co2/kwh): <span class="value"><?= $row['emission'] ?></span></div>
        </div>

        <?php } ?>
    </div>

</div>

<script>
function openModal() {
    document.getElementById("energyModal").style.display = "block";
}

function closeModal() {
    document.getElementById("energyModal").style.display = "none";
}

window.onclick = function(event) {
    let modal = document.getElementById("energyModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>
