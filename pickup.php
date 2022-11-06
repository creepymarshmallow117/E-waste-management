<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
@import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

* {
	box-sizing: border-box;
}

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

form {
	display: flex;
	align-items: left;
	justify-content: center;
	flex-direction: column;
	padding: 0 50px;
	height: 100%;
	text-align: center;
}

.container {
	background-color: #fff;
	border-radius: 10px;
  	box-shadow: 0 14px 28px rgba(0,0,0,0.25), 
			0 10px 10px rgba(0,0,0,0.22);
	position: relative;
	overflow: hidden;
	width: 768px;
	max-width: 100%;
	min-height: 480px;
}

.form-container {
	position: absolute;
	top: 0;
	height: 100%;
	transition: all 0.6s ease-in-out;
}

.pickup-request-container {
	left: 0;
	width: 100%;
	z-index: 2;
}

input {
	background-color: #eee;
	border: none;
	padding: 12px 15px;
	margin: 8px 0;
	width: 100%;
}

h1 {
	font-weight: bold;
    color: white;
    margin: 0;
}

h2{
    font-weight:bold;
    margin: 0;
}

button {
	border-radius: 20px;
	border: 1px solid;
	background: -webkit-linear-gradient(to right, #ffe600, #17bd4e);
	background: linear-gradient(to right, #ffe600, #17bd4e);
	color: #FFFFFF;
	font-size: 12px;
	font-weight: bold;
	padding: 12px 45px;
	letter-spacing: 1px;
	text-transform: uppercase;
	transition: transform 80ms ease-in;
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
	<a href="GenWasteGenHistory.php?email='<?php echo $_GET["email"] ?>'">Check waste disposal history</a>
    <h1>Request Collection</h1>
    <br><br>
    <div class="container" id="container">
    <div class="form-container pickup-request-container">
    <form action="pickup_process.php" method="POST">
    <h2>Add Item</h2>
    <br><br>
    <input type="text" value=<?php echo "\"" . $_GET["email"] . "\"" ?> name="useremail" readonly hidden>
        <div class = "selectWrapper">
		<select name="wid" id="wid">
        <?php 
			include 'sqlconn.php';
			$sql = "SELECT * FROM waste_types";
			$result = mysqli_query($conn, $sql);
			while($row2 = mysqli_fetch_assoc($result)){
		?>
        <option value='<?php echo $row2["waste_id"] ?>'><?php echo $row2["waste_type"] ?></option>
		<?php } ?>
		</select>
        </div><br>
        <label for="qty">Select Quantity</label>
        <input type="number" name="qty" id="qty"><br>
        <button type="submit">Submit</button> 
    </form>
    </div>
    </div>
</body>
</html>