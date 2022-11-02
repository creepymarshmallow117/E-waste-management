<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Document</title>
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
echo $total;
    ?>

    <h3><button id="myBtn" onclick="reqTruck()">Request Pickup</button></h3>



    <script>
        document.getElementById("myBtn").disabled = true;
    </script>



    <?php
    if($total>=100){
       echo '<script>document.getElementById("myBtn").disabled = false;</script>';
    }
    ?>

    <script>
        function reqTruck(){
            <?php
            $sql = "select * from pickup where location='Kothrud'";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)){
                $cust_name = $row['cust_name'];
                $phone = $row['phone'];
                $email = $row['email'];
                $location = $row['location'];
                $wname = $row['wname'];
                $qty = $row['qty'];
                $sql1 = "Insert into facility_center(cust_name, phone, email, location, wname, qty) values ('$cust_name', '$phone', '$email', '$location','$wname', '$qty')";
                mysqli_query($conn, $sql1);

                // delete from pickup table
                    }
                    
                    
            ?>
            alert("Pickup initiated successfully!");
        }
    
    </script>
    <!-- Display data for sorting -->

    <h3 align="center">Examine</h3>

    <div class="container">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Waste Name</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Recycle</th>
                    <th scope="col">Decompose</th>


                </tr>
            </thead>
            <tbody>
                <?php
                $sql2 = "Select * from facility_center";
                $result2 = mysqli_query($conn, $sql2);
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    echo '<tr><td>' . $row2["cust_name"] . '</td><td>' . $row2["wname"] . '</td><td>' . $row2["qty"] . '</td><td> <button type="button" class="btn btn-primary" onclick="#"><a href="#" class="text-light">Update</a></button> </td><td><button type="button" class="btn btn-danger" onclick="#"><a href="#" class="text-light">Delete</a></button></td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>