<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Document</title>
    <style>
        a:link, a:visited {
	border-radius: 20px;
  background-color: white;
  color: black;
  border: 2px solid #17bd4e;
  padding: 5px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}

a:hover, a:active {
	background: -webkit-linear-gradient(to right, #ffe600, #17bd4e);
	background: linear-gradient(to right, #ffe600, #17bd4e);	
  color: white;
}
    </style>
</head>
<body>
    <?php
        include 'sqlconn.php';
        $sql = "select * from pickup where location='Kothrud'";
        $result = mysqli_query($conn, $sql);
        $total = 0;
        while ($row = mysqli_fetch_assoc($result)) {
        if($row['wname'] == "Computer"){
            $cost=10;
        }
        else if($row['wname'] == "Phone"){
            $cost=5;
        }
        else if($row['wname'] == "Powerbank"){
            $cost=2;
        }
        $total = $total + ($cost*$row['qty']);

    }
    if(isset($_GET['cust_name'])){
        echo '<h1>customer is set</h1>';
        if(isset($_GET['type']) && $_GET['type'] == 1){
            echo '<h1>in update</h1>';
        }
        else if(isset($_GET['type']) && $_GET['type'] == 2){
            echo '<h1>in delete</h1>';
        }
    }
echo $total;
    ?>
    <!-- Display data for sorting -->

    <h3>Examine</h3>

    <div class="container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Waste Name</th>
                    <th scope="col">Quantity</th>
                    <?php
                       if($total>=100){
                        echo '<th scope="col">Recycle</th>
                                <th scope="col">Decompose</th>';
                       } 
                    ?>

                </tr>
            </thead>
            <tbody>
                <?php
                $sql2 = "Select * from pickup";
                $result2 = mysqli_query($conn, $sql2);
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    echo '<tr><td>' . $row2["cust_name"] . '</td><td>' . $row2["wname"] . '</td><td>' . $row2["qty"] . '</td>';
                    if($total>=100)
                        ?>
                        <td><a href="facility_dashboard.php?cust_name='<?php echo $row2["cust_name"]?>'&type=<?php echo 1; ?>">Update</a></td>
                        <td><a href="facility_dashboard.php?cust_name='<?php echo $row2["cust_name"]?>'&type=<?php echo 2; ?>">Delete</a></td></tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>