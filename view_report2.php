<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");
$type = $_GET['type'] ?? 1;
$statusFilter = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Report</title>
<link rel="stylesheet" href="reportstyle.css">
</head>
<body>
<div class="main">
<div class="report-container">
<a href="managerreports2.php" class="back-btn">⬅ Back</a>
<form method="GET" class="filter-form">
    <input type="hidden" name="type" value="<?php echo $type; ?>">

    <?php if($type == 1 || $type == 2): ?>
        <select name="status">
            <option value="">All Status</option>
            <option value="working" <?php if(($_GET['status'] ?? '')=='working') echo 'selected'; ?>>Working</option>
            <option value="maintenance" <?php if(($_GET['status'] ?? '')=='maintenance') echo 'selected'; ?>>Maintenance</option>
            <option value="Inoperative" <?php if(($_GET['status'] ?? '')=='Inoperative') echo 'selected'; ?>>Inoperative</option>
        </select>

        <button type="submit">Filter</button>
    <?php endif; ?>
</form>
<?php
/*Full Report */
if($type == 1){
    echo "<div class='report-title'>Full System Report</div>";
$sql = "
    SELECT devices.device_name, devices.department, devices.status,
    SUM(energy.total_hours) as total_hours,
    SUM(energy.energy_value) as total_energy,
    SUM(energy.emission) as total_emission
    FROM devices
    LEFT JOIN energy ON devices.id = energy.device_id
";

if($statusFilter != ''){
    $sql .= " WHERE devices.status = '$statusFilter' ";
}

$sql .= " GROUP BY devices.id";

$report = mysqli_query($conn, $sql);

    echo "<table class='report-table'>
    <thead>
    <tr>
    <th>Device</th>
    <th>Department</th>
    <th>Status</th>
    <th>Total Hours</th>
    <th>Energy(kWh)</th>
    <th>Emission (co2/kWh)</th>
    </tr>
    </thead>
    <tbody>";

    while($row = mysqli_fetch_assoc($report)){
        $statusClass = "status-working";
        if($row['status']=="maintenance") $statusClass="status-maintenance";
        elseif($row['status']=="Inoperative") $statusClass="status-inoperative";

        echo "<tr>
        <td>{$row['device_name']}</td>
        <td>{$row['department']}</td>
        <td class='$statusClass'>{$row['status']}</td>
        <td>".($row['total_hours']??0)."</td>
        <td>".($row['total_energy']??0)."</td>
        <td>".($row['total_emission']??0)."</td>
        </tr>";
    }
    echo "</tbody></table>";
}

/* Devices Report */
elseif($type == 2){
    echo "<div class='report-title'>Devices Report</div>";
 $sql = "SELECT * FROM devices";

if($statusFilter != ''){
    $sql .= " WHERE status = '$statusFilter' ";
}
$devices = mysqli_query($conn, $sql);
    echo "<table class='report-table'><thead><tr>
    <th>Device</th>
    <th>Department</th>
    <th>purchase date</th>
    <th>Status</th>
    </tr>
    </thead>
    <tbody>";
    while($row=mysqli_fetch_assoc($devices)){
        $statusClass="status-working";
        if($row['status']=="maintenance") $statusClass="status-maintenance";
        elseif($row['status']=="Inoperative") $statusClass="status-inoperative";
        echo "<tr>
        <td>{$row['device_name']}</td>
        <td>{$row['department']}</td>
        <td>{$row['purchase_date']}</td>
        <td class='$statusClass'>{$row['status']}</td>
        </tr>";
    }
    echo "</tbody></table>";
}

/* Energy Report */
elseif($type == 3){
    echo "<div class='report-title'>Energy Report</div>";
    $energy = mysqli_query($conn,"SELECT energy.*, devices.device_name FROM energy JOIN devices ON devices.id=energy.device_id");
    echo "<table class='report-table'><thead><tr>
    <th>Device</th>
    <th>Start Time</th>
    <th>End Time</th>
    <th> Operation Hours</th>
    <th>Energy(kwh)</th>
    <th>Emission(co2/kWh)</th>
    </tr>
    </thead>
    <tbody>";
    while($row=mysqli_fetch_assoc($energy)){
        echo "<tr>
        <td>{$row['device_name']}</td>
        <td>{$row['start_time']}</td>
        <td>{$row['end_time']}</td>
        <td>{$row['total_hours']}</td>
        <td>{$row['energy_value']}</td>
        <td>{$row['emission']}</td>
        </tr>";
    }
    echo "</tbody></table>";
}
/* Maintenance Report */
elseif($type == 4){

    echo "<div class='report-title'>Maintenance Report</div>";

    $maintenance = mysqli_query($conn,"
        SELECT maintenance.*, devices.device_name 
        FROM maintenance 
        JOIN devices ON devices.id = maintenance.device_id
    ");

    echo "<table class='report-table'>
    <thead>
    <tr>
        <th>ID</th>
        <th>Device</th>
        <th>Date</th>
        <th>Cost</th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>";

    while($row = mysqli_fetch_assoc($maintenance)){
        echo "<tr>
            <td>{$row['maintenance_id']}</td>
            <td>{$row['device_name']}</td>
            <td>{$row['maintenance_date']}</td>
            <td>{$row['cost']}</td>
            <td>{$row['note']}</td>
        </tr>";
    }

    echo "</tbody></table>";
}
?>

</div>
</div>
</body>
</html>