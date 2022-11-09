<?php



include 'sqlconn.php';
$wid = $_POST["wid"];
$qty = $_POST["qty"];
$email = $_POST["useremail"];


$sql1 = "select * from user WHERE email = '$email'";
$result = mysqli_query($conn, $sql1);
$row = mysqli_fetch_assoc($result);
$address = $row['address'];

$sql = "INSERT INTO pickup(email, wid, qty, location) VALUES ('$email','$wid', '$qty','$address')";
$run = mysqli_query($conn, $sql);
if ($run == true) {
    echo "<script type='text/javascript'>
    alert('Pickup requested successfully!');
    
 </script>";
 header( "refresh:0.2;url=pickup.php?email=$email"); 
} else {
    echo '<script> alert("Error while inserting") </script>';

}


?>