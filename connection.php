<?php
    $conn = mysqli_connect("localhost","root","","mydatabase");
    if(!($conn)){
        echo "connection not established";
    }
?>