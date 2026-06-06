<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT * FROM devices";

if($statusFilter != '' && $statusFilter != 'all'){
    $sql .= " WHERE status='$statusFilter'";
}

$devices = mysqli_query($conn, $sql);

if(isset($_POST['update_status'])){
    $id = $_POST['device_id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE devices SET status='$status' WHERE id=$id");
    header("Location: Devices.php");
    exit();
}

if(isset($_POST['add_maintenance'])){
    $device_id = $_POST['device_id'];
    $note = $_POST['note'];

    mysqli_query($conn, "INSERT INTO maintenance (device_id, note) VALUES ('$device_id','$note')");
    header("Location: Devices.php");
    exit();
}

if(isset($_POST['add_energy'])){
    $device_id = $_POST['device_id'];
    $hours = $_POST['hours'];

    $device = mysqli_fetch_assoc(mysqli_query($conn, "SELECT power FROM devices WHERE id=$device_id"));
    $power = $device['power'];

    $energy_value = $power * $hours;

    mysqli_query($conn, "INSERT INTO energy (device_id, hours, energy_value) 
                         VALUES ('$device_id','$hours','$energy_value')");

    header("Location: Devices.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Devices</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
</head>
<body>

<div class="sidebar">
<?php include 'sidebar.php'; ?>
</div>

<div class="main">
    <h1>Assigned Devices</h1>
    <br><br>
    <h3>update the devices status :</h3>

<form method="GET" style="margin:10px 0;">
    <label>Filter by status: </label>
    <select name="status" onchange="this.form.submit()">
        <option value="all" <?= ($statusFilter=='all'?'selected':'') ?>>All</option>
        <option value="working" ".($statusFilter=='working'?'selected':'').">Working</option>
        <option value="maintenance" ".($statusFilter=='maintenance'?'selected':'').">Maintenance</option>
        <option value="Inoperative" ".($statusFilter=='Inoperative'?'selected':'').">Inoperative</option>
    </select>
</form>
    <div class="devices-container">
        <?php while($row = mysqli_fetch_assoc($devices)) { ?>
        <div class="device-card">
            <h3><?= $row['device_name'] ?></h3>
            <div class="device-info">ID: <?= $row['id'] ?></div>
            <div class="status">
                Status: <?= isset($row['status']) ? $row['status'] : 'N/A' ?>
            </div>
            <form method="POST" class="form-inline">
                <input type="hidden" name="device_id" value="<?= $row['id'] ?>">
                <select name="status">
                    <option value="">Select</option>
                    <option value="working">Working</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="Inoperative">Inoperative</option>
                </select>
                <button name="update_status">Update</button>
            </form>
        </div>
        <?php } 
        ?>
    </div>
</div>

</body>
</html>
