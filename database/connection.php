<?php
    $host = ""; 
    $user = "root";
    $password = "";
    $dbname = "velour"; 

    $conn = new mysqli($host, $user, $password, $dbname);

    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }
?>