<?php
include 'sqlconn.php';

$email = $_POST["email"];
$password = $_POST["password"];

$sql = "select * from user";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['email'] == $email && $row['password'] == $password) {
        // function($email);
        header("location:pickup.php?email=$email");
        echo 'success';
        break;
    }else{
        echo '<script>window.alert("Incorrect email Password"); 
        window.location = "index.html";
         </script>';
        
    
    }
}

?>
