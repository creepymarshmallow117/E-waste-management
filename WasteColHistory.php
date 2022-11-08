<html>
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
        include 'sqlconn.php';
        $sql = "SELECT waste_types.waste_type as wname, pickup.qty as qty FROM pickup INNER JOIN waste_types ON waste_types.waste_id = pickup.wid AND pickup.is_collected =True";
        $result = mysqli_query($conn, $sql);
        if(isset($_POST['month_select'])){
            echo '<h1>'.$_POST["month_select"].'</h1>';
            $sql = "SELECT waste_types.waste_type as wname, pickup.qty as qty FROM pickup INNER JOIN waste_types ON waste_types.waste_id = pickup.wid AND pickup.is_collected = True AND collection_date LIKE '%".$_POST['month_select']."%' ";
            $result = mysqli_query($conn, $sql);
        }else{
            echo "<h1>error</h1>";
        }
    ?>
    <style>
                body {
	display: flex;
	justify-content: center;
	align-items: center;
	flex-direction: column;)
	font-family: 'Montserrat', sans-serif;
	height: 100vh;
	margin: -20px 0 50px;
	background: -webkit-linear-gradient(to right, #ffe600, #17bd4e);
	background: linear-gradient(to right, #ffe600, #17bd4e);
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

select {
	position: relative;
  	font-family: Arial;
  background-color: white;
  border:0px solid;
  padding: 0 1em 0 0;
  margin: 0;
  width: 100%;
  font-family: inherit;
  font-size: inherit;
  cursor: inherit;
  line-height: inherit;
  z-index: 1;

}
.selectWrapper{
  border-radius:36px;
  display:inline-block;
  overflow:hidden;
  background:#cccccc;
  border:3px solid #38e772;
}
        </style>
</head>
    <body>
    <div class="container">
    <h1>Waste generation history</h1>
    <form action="WasteColHistory.php" method="POST">
	<div class = "selectWrapper">
        <input type="month" id="month_select" name = "month_select">pick date</input>
	</div>
    <button type="submit">Confirm</button>
</form>
    <table class="table table-bordered table-hover">
    <thead>
            <tr>
                <th scope="col">Waste type</th>
                <th scope="col">Qty</th>
            </tr>
    </thead>
    <tbody>
    <?php 
        while($row2 = mysqli_fetch_assoc($result)){
            echo '<tr><td>' . $row2["wname"] . '</td><td>' . $row2["qty"] . '</td></tr>';
        }
    ?>
</tbody>
</table>
</div>
</body>
</html>