<html>
    <?php
        include 'sqlconn.php';
        $sql = "SELECT waste_types.waste_type as wname, pickup.qty as qty FROM pickup INNER JOIN waste_types ON waste_types.waste_id = pickup.wid AND email=".$_GET["email"]."";
        $result = mysqli_query($conn, $sql);

    ?>
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
	display: flex;
	justify-content: center;
	align-items: center;
	flex-direction: column;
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
    </style>
</head>
    <body>
    <div class="container">
    <h1>Waste generation history</h1>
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