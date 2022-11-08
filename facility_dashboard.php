<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Document</title>
    <style>
@import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

* {
	box-sizing: border-box;
}
        html,
body {
	height: 100%;
}

body {
	margin: 0;
	background: -webkit-linear-gradient(to right, #ffe600, #17bd4e);
	background: linear-gradient(to right, #ffe600, #17bd4e);
	font-family: sans-serif;
	font-weight: 100;
}

.container {
	position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);
}

table {
    border-radius: 20px;
	width: 800px;
    background: white;
	border-collapse: collapse;
	overflow: hidden;
	box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

th,
td {
	padding: 15px;
	background-color: rgba(255,255,255,0.2);
	color: black;
}

th {
	text-align: left;
}

thead {
	th {
		background-color: #55608f;
	}
}

tbody {
	tr {
		&:hover {
			background-color: rgba(255,255,255,0.3);
		}
	}
	td {
		position: relative;
		&:hover {
			&:before {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				top: -9999px;
				bottom: -9999px;
				background-color: rgba(255,255,255,0.2);
				z-index: -1;
			}
		}
	}
}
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

h1 {
	font-weight: bold;
	margin: 0;
    color: black;
    align:center;
}

    </style>
</head>
<body>
    <?php
        include 'sqlconn.php';
        $sql = "select * from pickup";
        $result = mysqli_query($conn, $sql);
        $total = 0;
        while ($row = mysqli_fetch_assoc($result)) {
        if($row['wid'] == 1){
            $cost=5;
        }
        else if($row['wid'] == 2){
            $cost=10;
        }
        else if($row['wid'] == 3){
            $cost=20;
        }
        $total = $total + ($cost*$row['qty']);

    }
    if(isset($_GET['id'])){
        if(isset($_GET['type']) && $_GET['type'] == 0){
            $updateQuery = "UPDATE pickup SET is_collected = True, collection_date ='".date('y-m-d'). "' WHERE id = ".$_GET["id"]."";
            if(mysqli_query($conn, $updateQuery)){
                echo '<script>window.alert("collection confirmed");</script>';
            }
        }
        if(isset($_GET['type']) && $_GET['type'] == 1){
            $updateQuery = "UPDATE pickup SET recycle_decompose = 1 WHERE id = ".$_GET["id"]."";
            if(mysqli_query($conn, $updateQuery)){
                echo '<script>window.alert("put for recycling");</script>';
            }
        }
        else if(isset($_GET['type']) && $_GET['type'] == 2){
            $updateQuery = "UPDATE pickup SET recycle_decompose = 2 WHERE id = ".$_GET["id"]."";
            if(mysqli_query($conn, $updateQuery)){
                echo '<script>window.alert("put for decomposition");</script>';
            }
        }
    }
    ?>
    <div class="container">
    <a href="WasteColHistory.php?email='<?php echo $_GET["email"] ?>'">Check collection history</a>
        <table class="table table-bordered table-hover">
        <h1>Waste Segeragation</h1><br>
            <thead>
                <tr>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Waste Name</th>
                    <th scope="col">Quantity</th>
                    <?php
                       if($total>=100){
                        echo '
                            <th scope="col">Collection</th>
                            <th scope="col">Recycle</th>
                            <th scope="col">Decompose</th>';
                       } 
                    ?>

                </tr>
            </thead>
            <tbody>
                <?php
                $sql2 = "Select pickup.id as id, pickup.email as email, pickup.qty as qty, pickup.is_collected as is_collected, pickup.recycle_decompose recycle_decompose, waste_types.waste_type as wname from pickup INNER JOIN waste_types on waste_types.waste_id = pickup.wid";
                $result2 = mysqli_query($conn, $sql2);
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    echo '<tr><td>' . $row2["email"] . '</td><td>' . $row2["wname"] . '</td><td>' . $row2["qty"] . '</td>';
                    if($total>=100){
                        ?>
                        <?php if($row2['is_collected'] == False){ ?>
                            <td><a href="facility_dashboard.php?email='<?php echo $_GET['email'] ?>'&id='<?php echo $row2["id"]?>'&type=<?php echo 0; ?>">Collect</a></td>
                        <?php }else{ ?>
                            <td>Collected</td>
                            <?php if($row2["recycle_decompose"] == 1){ ?>
                                    <td>Confirmed for recycling</td>
                                    <td>NA</td></tr>
                            <?php 
                                }else if($row2['recycle_decompose'] == 2){?>
                                    <td>NA</td>
                                    <td>Confirmed for decomposition</td></tr>
                            <?php }else{?>
                                <td><a href="facility_dashboard.php?email='<?php echo $_GET['email'] ?>'&id='<?php echo $row2["id"];?>'&type=<?php echo 1; ?>">Recycle</a></td>
                                <td><a href="facility_dashboard.php?email='<?php echo $_GET['email'] ?>'&id='<?php echo $row2["id"];?>'&type=<?php echo 2; ?>">Decompose</a></td></tr>
                                
                            <?php  }  } }?>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>