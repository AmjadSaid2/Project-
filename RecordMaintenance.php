<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$devices = mysqli_query($conn, "SELECT * FROM devices");
$maintenance = mysqli_query($conn, "SELECT * FROM maintenance");

$query = "
SELECT devices.id, devices.device_name, maintenance.maintenance_date, maintenance.note, maintenance.cost
FROM devices
LEFT JOIN maintenance ON devices.id = maintenance.device_id
ORDER BY 
    (maintenance.maintenance_date IS NULL) ASC,
    devices.id,
    maintenance.maintenance_date DESC
";

$result = mysqli_query($conn, $query);

$grouped = [];
while($row = mysqli_fetch_assoc($result)){
    $id = $row['id'];

    if(!isset($grouped[$id])){
        $grouped[$id] = [
            'id' => $row['id'],
            'device_name' => $row['device_name'],
            'items' => []
        ];
    }

    if($row['maintenance_date'] || $row['note'] || $row['cost']){
        $grouped[$id]['items'][] = [
            'maintenance_date' => $row['maintenance_date'],
            'note' => $row['note'],
            'cost' => $row['cost']
        ];
    }
}


if(isset($_POST['add_maintenance'])){
    $device_id = $_POST['device_id'];
    $maintenance_date = $_POST['maintenance_date'];
    $cost= $_POST['cost'];
    $note = $_POST['note'];

    mysqli_query($conn, "INSERT INTO maintenance (device_id, maintenance_date, cost ,note) VALUES ('$device_id','$maintenance_date', '$cost','$note')");
    header("Location: RecordMaintenance.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>maintenance Records</title>

<link rel="stylesheet" href="style2.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</style>
</head>

<body>

<div class="sidebar">
<?php include 'sidebar.php'; ?>
</div>

<div class="main">

<h1>Maintenance Records</h1>
<br>

<button onclick="openModal()" class="add-btn">
    <i class="fa fa-plus"></i> Add Maintenance
</button>

<button type="button" onclick="toggleMaintenance()" class="view-btn">
    <i class="fa fa-eye"></i> View Maintenance Records
</button>

<div id="maintenanceModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>

        <form method="POST" class="popup-form">

            <select name="device_id" required>
                <?php
                $devices2 = mysqli_query($conn, "SELECT * FROM devices");
                while($d = mysqli_fetch_assoc($devices2)){
                    echo "<option value='{$d['id']}'>{$d['device_name']}</option>";
                }
                ?>
            </select>

            <input type="date" name="maintenance_date" required>
            <input type="number" name="cost" placeholder="Maintenance cost" required>
            <input type="text" name="note" placeholder="Maintenance note" required>

            <button name="add_maintenance">Add</button>

        </form>
    </div>
</div>

<?php

$today = date('Y-m-d');

foreach($grouped as $g){

    if(!empty($g['items'])){

        $last = $g['items'][0]['maintenance_date'];

        $next = date('Y-m-d', strtotime($last . ' +30 days'));

        if($today >= $next){
            echo "
            <div style='background:#ffdddd;color:red;padding:10px;margin-bottom:10px;border-radius:8px;font-weight:bold;'>
                Maintenance required for device: {$g['device_name']}
            </div>
            ";
        }
    }
}
?>

<div id="maintenanceTable" class="table-view">

<table>
<tr>
    <th>Device</th>
    <th>Maintenance Date</th>
    <th>Note</th>
    <th>Next Maintenance</th>
</tr>

<?php
foreach($grouped as $g){

    if(!empty($g['items'])){

        foreach($g['items'] as $m){

            $next = date('Y-m-d', strtotime($m['maintenance_date'].' +30 days'));
?>

<tr>
    <td><?= $g['device_name'] ?></td>
    <td><?= $m['maintenance_date'] ?></td>
    <td><?= $m['note'] ?></td>
    <td><?= $next ?></td>
</tr>

<?php
        }
    }
}
?>

</table>

</div>

<div class="cards-container">

<?php foreach($grouped as $g){ ?>

    <div class="card">
        <h3><?= $g['device_name'] ?></h3>

        <div class="info"><span class="label">Device ID:</span> <?= $g['id'] ?></div>

        <?php if(empty($g['items'])){ ?>
            <div class="info">No maintenance records</div>
        <?php } else { ?>
            <?php foreach($g['items'] as $m){ ?>
                <div style="margin-top:8px; padding-top:8px; border-top:1px solid #eee;">
                    <div class="info"><span class="label">Date:</span> <?= $m['maintenance_date'] ?></div>
                    <div class="info"><span class="label">Cost:</span> <?= $m['cost'] ?></div>
                    <div class="info"><span class="label">Note:</span> <?= $m['note'] ?></div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

<?php } ?>

</div>

</div>

<script>
function openModal(){
    document.getElementById("maintenanceModal").style.display = "block";
}

function closeModal(){
    document.getElementById("maintenanceModal").style.display = "none";
}

window.onclick = function(event){
    let modal = document.getElementById("maintenanceModal");
    if(event.target == modal){
        modal.style.display = "none";
    }
}

function toggleMaintenance(){

    let table = document.getElementById("maintenanceTable");

    if(table.style.display === "none" || table.style.display === ""){
        table.style.display = "block";
    } else {
        table.style.display = "none";
    }
}
</script>

</body>
</html>
