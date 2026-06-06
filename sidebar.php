<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <br>

    <div class="sidebar-profile">
        <img src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png" alt="Profile">
    </div>
    <h2>Technician</h2>
    <br>
    <ul>
        <li class="<?= ($current == 'dashboard.php') ? 'active' : '' ?>">
            <a href="dashboard.php">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>

        <li class="<?= ($current == 'Devices.php') ? 'active' : '' ?>">
            <a href="Devices.php">
                <i class="fa-solid fa-microchip"></i>
                Devices
            </a>
        </li>

        <li class="<?= ($current == 'energy.php') ? 'active' : '' ?>">
            <a href="energy.php">
                <i class="fa-solid fa-bolt"></i>
                Calculate Energy
            </a>
        </li>

        <li class="<?= ($current == 'RecordMaintenance.php') ? 'active' : '' ?>">
            <a href="RecordMaintenance.php">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                Maintenance Records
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

