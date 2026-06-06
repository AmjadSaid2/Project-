<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (isset($_POST['add_device'])) {
    $device_name = $_POST['device_name'];
    $department = $_POST['department'];
    $purchase_date = $_POST['purchase_date'];
    $purchase_cost = $_POST['purchase_cost'];
    $lifespan = $_POST['lifespan'];
    $power = $_POST['power'];

    $insert = "INSERT INTO devices (device_name, department, purchase_date, purchase_cost, lifespan ,Power) 
               VALUES ('$device_name', '$department', '$purchase_date','$purchase_cost' ,'$lifespan' ,'$power')";

    mysqli_query($conn, $insert);

    header("Location: device.php");
    exit();
}

if (isset($_POST['update_device'])) {
    $id = $_POST['id'];
    $device_name = $_POST['device_name'];
    $department = $_POST['department'];
    $purchase_date = $_POST['purchase_date'];
    $purchase_cost = $_POST['purchase_cost'];
    $lifespan = $_POST['lifespan'];
    $power = $_POST['power'];

    $update = "UPDATE devices SET 
        device_name='$device_name',
        department='$department',
        purchase_date='$purchase_date',
        purchase_cost='$purchase_cost',
        lifespan='$lifespan',
        power='$power'
        WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: device.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    mysqli_query($conn, "DELETE FROM devices WHERE id = $delete_id");

    header("Location: device.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM devices");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Device</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  

</head>
<body>

<div class="sidebar">
<?php include 'admin_sidebar.php'; ?>   
</div>

<div class="main">

    <div class="topbar">
        <h1>Manage your Device</h1>
        <br><br><br>
    </div>

    <div class="content">

        <div class="header-row">
            <h2>Devices List </h2>
            <button onclick="openModal()" class="add-btn">
                <i class="fa fa-plus"></i> Add Device
            </button>
        </div>

        <div id="deviceModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>

                <form method="POST" class="add-form popup-form">
                    <input type="text" name="device_name" placeholder="Device Name" required>
                    <input type="text" name="department" placeholder="Department" required>
                    <input type="date" name="purchase_date" required>
                    <input type="number" name="purchase_cost" placeholder="Purchase cost" required>
                    <input type="number" name="lifespan" placeholder="Life Span (years)" required>
                    <input type="number" step="0.1" name="power" placeholder="power (kW)" required>

                    <button type="submit" name="add_device">Add Device</button>
                </form>
            </div>
        </div>
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeEditModal()">&times;</span>

                <form method="POST" class="add-form popup-form">
                    <input type="hidden" name="id" id="edit_id">

                    <input type="text" name="device_name" id="edit_name" required>
                    <input type="text" name="department" id="edit_department" required>
                    <input type="date" name="purchase_date" id="edit_date" required>
                    <input type="number" name="purchase_cost" id="edit_cost" required>
                    <input type="number" name="lifespan" id="edit_life" required>
                    <input type="number" step="0.1" name="power" id="edit_power" required>

                    <button type="submit" name="update_device">Update Device</button>
                </form>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Device Name</th>
                    <th>Department</th>
                    <th>Purchase date</th>
                    <th>Purchase cost (OMR)</th>
                    <th>Life Span</th>
                    <th>Power</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['device_name'] ?></td>
                    <td><?= $row['department'] ?></td>
                    <td><?= $row['purchase_date'] ?></td>
                    <td><?= $row['purchase_cost'] ?></td>
                    <td><?= $row['lifespan'] ?></td>
                    <td><?= $row['power'] ?></td>
                    <td>
                        <a href="#" onclick="openEditModal(
                            '<?= $row['id'] ?>',
                            '<?= $row['device_name'] ?>',
                            '<?= $row['department'] ?>',
                            '<?= $row['purchase_date'] ?>',
                            '<?= $row['purchase_cost'] ?>',
                            '<?= $row['lifespan'] ?>',
                            '<?= $row['power'] ?>'
                        )">Edit</a> |

                        <a href="device.php?delete_id=<?= $row['id'] ?>" 
                        onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>

    </div>

</div>

<script>
function openModal() {
    document.getElementById("deviceModal").style.display = "block";
}

function closeModal() {
    document.getElementById("deviceModal").style.display = "none";
}

window.onclick = function(event) {
    let modal = document.getElementById("deviceModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>
<script>
function openEditModal(id, name, dept, date, cost, life, power) {
    document.getElementById("editModal").style.display = "block";

    document.getElementById("edit_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_department").value = dept;
    document.getElementById("edit_date").value = date;
    document.getElementById("edit_cost").value = cost;
    document.getElementById("edit_life").value = life;
    document.getElementById("edit_power").value = power;
}

function closeEditModal() {
    document.getElementById("editModal").style.display = "none";
}
</script>

</body>
</html>