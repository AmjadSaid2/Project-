<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");


$devices = mysqli_query($conn, "SELECT * FROM devices");


if(isset($_POST['update_status'])){
    $id = $_POST['device_id'];
    $status = $_POST['status'];
    $department = $_POST['$department'];

    mysqli_query($conn, "UPDATE devices SET status='$status' WHERE id=$id");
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
<?php include 'manager_sidebar.php'; ?>
</div>

<div class="main">
    <h1>Assigned Devices</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Device</th>
            <th>department</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($devices)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['device_name'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= isset($row['status']) ? $row['status'] : 'N/A' ?></td>

        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>

