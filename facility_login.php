<?php

include 'sqlconn.php';

$email = $_POST["email"];
$password = $_POST["password"];


$sql = "select * from facility";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['email'] == $email && $row['password'] == $password) {
        echo "<script type='text/javascript'>
    alert('Login successful!');
    
 </script>";
        header("refresh:0.2;url=facility_dashboard.php?email=$email");
        break;
    }else{
        echo '<script>window.alert("Incorrect email Password"); 
        window.location = "facility_login.html";
         </script>';
        
    }
}

?>