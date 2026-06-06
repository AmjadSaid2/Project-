<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <br>
    <div class="sidebar-profile">
        <img src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png" alt="Profile">
    </div>
    <h2>Admin</h2>
    <br>
    <ul>
        <li class="<?= ($current == 'admin.php') ? 'active' : '' ?>">
            <a href="admin.php">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>

        <li class="<?= ($current == 'user.php') ? 'active' : '' ?>">
            <a href="user.php">
                <i class="fa-solid fa-users"></i>
                Manage User
            </a>
        </li>

        <li class="<?= ($current == 'device.php') ? 'active' : '' ?>">
            <a href="device.php">
                <i class="fa-solid fa-laptop"></i>
                Manage Device
            </a>
        </li>

        <li class="<?= ($current == 'department.php') ? 'active' : '' ?>">
            <a href="department.php">
                <i class="fa-solid fa-building"></i>
                 Departments
            </a>
        </li>

        <li class="<?= ($current == 'report.php') ? 'active' : '' ?>">
            <a href="report.php">
                <i class="fa-solid fa-file-lines"></i>
                Reports
            </a>
        </li>
        <li>
            <a href="logout.php" class="logout">
              <i class="fa-solid fa-right-from-bracket"></i>
              Logout
            </a>
        </li>
    </ul>
</div>