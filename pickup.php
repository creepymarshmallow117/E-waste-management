<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>WELCOME <?php 
    include 'sqlconn.php';
    $email = $_GET["email"];
    $sql = "select * from user where email='$email'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    echo $row['name'];?></h1>


<h3>Add Item</h3>

    <form action="pickup_process.php" method="POST">
    <input type="text" value=<?php echo "\"" . $_GET["email"] . "\"" ?> name="useremail" readonly hidden>
    <li>
        <label for="Wname">Select type</label>
        <select name="wname" id="wname">
            <option value="Computer">Computer</option>
            <option value="Phone">Phone</option>
            <option value="Powerbank">Power Bank</option>
        </select><br>
        <label for="qty">Select Quantity</label>
        <input type="number" name="qty" id="qty"><br>
        </li>
        <input type="submit" value="Submit">

        <a href="index.html">Login</a>

    </form>
    
</body>
</html>