<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$type = $_GET['type'] ?? 1;

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=report.xls");

/* Full Report */
if($type == 1){

    echo "Device\tDepartment\tStatus\tHours\tEnergy\tEmission\n";

    $report = mysqli_query($conn, "
        SELECT 
            devices.device_name,
            devices.department,
            devices.status,
            SUM(energy.total_hours) as total_hours,
            SUM(energy.energy_value) as total_energy,
            SUM(energy.emission) as total_emission
        FROM devices
        LEFT JOIN energy ON devices.id = energy.device_id
        GROUP BY devices.id
    ");

    while($row = mysqli_fetch_assoc($report)){
        echo $row['device_name'] . "\t" .
             $row['department'] . "\t" .
             $row['status'] . "\t" .
             ($row['total_hours'] ?? 0) . "\t" .
             ($row['total_energy'] ?? 0) . "\t" .
             ($row['total_emission'] ?? 0) . "\n";
    }
}

/* Devices Report */
elseif($type == 2){

    echo "Device\tDepartment\tPurchase Date\tStatus\n";

    $devices = mysqli_query($conn, "SELECT * FROM devices");

    while($row = mysqli_fetch_assoc($devices)){
        echo $row['device_name'] . "\t" .
             $row['department'] . "\t" .
             $row['purchase_date'] . "\t" .
             $row['status'] . "\n";
    }
}

/* Energy Report */
elseif($type == 3){

    echo "Device\tStart Time\tEnd Time\tOperation Hours\tEnergy\tEmission\n";

    $energy = mysqli_query($conn, "
        SELECT energy.*, devices.device_name 
        FROM energy
        JOIN devices ON devices.id = energy.device_id
    ");

    while($row = mysqli_fetch_assoc($energy)){
        echo $row['device_name'] . "\t" .
             $row['start_time'] . "\t" .
             $row['end_time'] . "\t" .
             $row['total_hours'] . "\t" .
             $row['energy_value'] . "\t" .
             $row['emission'] . "\n";
    }
}

/*  Maintenance Report */
elseif($type == 4){

    echo "ID\tDevice\tDate\tCost\tNote\n";

    $maintenance = mysqli_query($conn,"
        SELECT maintenance.*, devices.device_name 
        FROM maintenance 
        JOIN devices ON devices.id = maintenance.device_id
    ");

    while($row = mysqli_fetch_assoc($maintenance)){
        echo $row['maintenance_id'] . "\t" .
             $row['device_name'] . "\t" .
             $row['maintenance_date'] . "\t" .
             $row['cost'] . "\t" .
             $row['note'] . "\n";
    }
}
?>