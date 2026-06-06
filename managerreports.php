<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$maintenance = mysqli_query($conn, "SELECT * FROM maintenance");

$energy = mysqli_query($conn, "SELECT * FROM energy");

$data = mysqli_query($conn, "
SELECT devices.device_name, 
       devices.lifespan,
       devices.purchase_date,
       devices.purchase_cost,
       SUM(energy.total_hours) as total_hours,
       SUM(energy.energy_value) as total_energy,
       SUM(energy.emission) as total_emission,
       COALESCE(SUM(maintenance.cost), 0) as total_maintenance_cost
FROM energy
LEFT JOIN devices ON devices.id = energy.device_id
LEFT JOIN maintenance ON devices.id = maintenance.device_id
GROUP BY devices.device_name, devices.lifespan, devices.purchase_date
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager - Performance Reports</title>

    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  
</head>
<body>

<div class="sidebar">
<?php include 'manager_sidebar.php'; ?>
</div>

<div class="main">

    <h1>Device Performance Reports</h1>

    <table>
        <tr>
            <th>Device</th>
            <th>Total working Hours</th>
            <th>Total Energy (kWh)</th>
            <th>Total CO2 Emissions </th>
            <th>orginal Life Span</th>
            <th>Expected Lifespan</th>
            <th>purchase price</th>
            <th>Total maintenance cost</th>
            <th>Recommendation</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($data)) { 

            $hours = $row['total_hours'];
            $lifespan = $row['lifespan'];
            $purchase_date = $row['purchase_date'];

            $purchase = new DateTime($purchase_date);
            $today = new DateTime();
            $diff = $purchase->diff($today);

            $years_used = $diff->days / 365;

            $remaining_base = $lifespan - $years_used;

            if ($remaining_base < 0) {
                $remaining_base = 0;
            }

            $expected_hours = $diff->days * 8;

            $usage_factor = ($expected_hours > 0) ? ($hours / $expected_hours) : 1;

            $expected_remaining = $remaining_base / max(1, $usage_factor);

            if ($expected_remaining < 0) {
                $expected_remaining = 0;
            }
            if($row['total_maintenance_cost'] > $row['purchase_cost']){
                $status = "danger";
                $rec = "Replace the device (maintenance cost exceeded purchase price)";
            } else {
                $status = "normal";
                $rec = "No replacement is needed; continued use is recommended";
            }
        ?>

        <tr>
            <td><?= $row['device_name'] ?></td>
            <td><?= $hours ?></td>
            <td><?= $row['total_energy'] ?> kWh</td>
            <td><?= $row['total_emission'] ?></td>
            

            <td><?= $lifespan ?> years</td>

            <td class="<?= $life_status ?>">
                <?= round($expected_remaining, 2) ?> years
            </td>
            
            <td><?= $row['purchase_cost'] ?> OMR</td>

            
            <td><?= $row['total_maintenance_cost'] ?> OMR</td>


            <td><?= $rec ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>



