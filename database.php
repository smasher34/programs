<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_error', 1);
error_reporting(E_ALL);


include 'connect.php';
/*
if ($db) {
    echo "Database connection established.";
} else {
    echo "Failed to connect to the database.";
}*/
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['next_item'])){
    
}

?>