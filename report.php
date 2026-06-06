<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

$reports = [
    [
        "id" => 1,
        "name" => "Full System Report",
        "date" => date("Y-m-d")
    ],
    [
        "id" => 2,
        "name" => "Devices Report",
        "date" => date("Y-m-d")
    ],
    [
        "id" => 3,
        "name" => "Energy Report",
        "date" => date("Y-m-d")
    ],
    [
        "id" => 4,
        "name" => "Maintenamce Report",
        "date" => date("Y-m-d") 
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  
</head>
<body>
    <div class="sidebar2">
    <?php include 'admin_sidebar.php'; ?>
    </div>

    <div class="main">
        <div class="topbar">
            <h1>Reports</h1>
        </div>

        <div class="content">
            <h4>Reports List</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Report Name</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
<tbody>
            <?php foreach($reports as $report): ?>
                <tr>
                    <td><?= $report['id'] ?></td>
                    <td><?= $report['name'] ?></td>
                    <td><?= $report['date'] ?></td>
                    <td>
                        <a href="view_report.php?type=<?= $report['id'] ?>">View</a> |
                        <a href="download_report.php?type=<?= $report['id'] ?>">Download</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>

            </table>
        </div>
    </div>
</body>
</html>