<?php
$conn = new mysqli("localhost", "root", "", "mydatabase");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
$sql = "SELECT DISTINCT department FROM devices";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Department</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  
</head>
<body>
    <div class="sidebar2">
    <?php include 'admin_sidebar.php'; ?>
    </div>

    <div class="main">
        <div class="topbar">
            <h1>Departments List</h1>
        </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                    </tr>
                </thead>
<tbody>
<?php
$id = 1;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $id++ . "</td>";
        echo "<td>" . $row['department'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No data</td></tr>";
}
?>
</tbody>
            </table>
        </div>
    </div>
</body>
</html>