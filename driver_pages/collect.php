<?php
include '../sqlconn.php';
session_start();
if (!isset($_SESSION["loggedIn"]) || !$_SESSION["loggedIn"]) {
    header("Location: driver_login.php");
}

$id = $_GET['id'];

$updateQuery = "UPDATE selects SET is_collected = True WHERE select_id = $id";
            if(mysqli_query($conn, $updateQuery)){
                header("refresh:0.2;url=driver_dashboard.php");
            }
            else{
                echo '<script>window.alert("Cannot Update");</script>';
            }
?>