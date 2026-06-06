<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
   <br>
    
    <div class="sidebar-profile">
        <img src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png" alt="Profile">
    </div>
    <h2>Manager</h2>
    <br>
    <ul>
        <li class="<?= ($current == 'manager.php') ? 'active' : '' ?>">
            <a href="manager.php">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>
        
        <li class="<?= ($current == 'AsDevices.php') ? 'active' : '' ?>">
            <a href="AsDevices.php">
                <i class="fa-solid fa-microchip"></i>
               Devices
            </a>
        </li>
        <li class="<?= ($current == 'managerreports.php') ? 'active' : '' ?>">
            <a href="managerreports.php">
                <i class="fa-solid fa-table"></i>
                Performance Report
            </a>
        </li>
                <li class="<?= ($current == 'managerreports2.php') ? 'active' : '' ?>">
            <a href="managerreports2.php">
                <i class="fa-solid fa-file-lines"></i>
                General Report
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