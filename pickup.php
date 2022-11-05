<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
    <style>
        * {
	box-sizing: border-box;
}
body {
	background: #f6f5f7;
	display: flex;
	justify-content: center;
	align-items: center;
	flex-direction: column;
	font-family: 'Montserrat', sans-serif;
	height: 100vh;
	margin: -40px 0 50px;
}
.container {
    text-align: center;
    color: #fff;
	margin-top:30px;
	background: -webkit-linear-gradient(to right, #17bd4e, #38e772);
	background: linear-gradient(to right, #17bd4e, #38e772);
	background-color: #fff;
	border-radius: 10px;
  	box-shadow: 0 14px 28px rgba(0,0,0,0.25), 
			0 10px 10px rgba(0,0,0,0.22);
	position: relative;
	overflow: hidden;
	width: 700px;
	max-width: 100%;
	min-height: 480px;
}
form {
	color: white;
	display: flex;
	align-items: left;
	justify-content: center;
	flex-direction: column;
	padding: 0 50px;
	height: 100%;
	text-align: center;
}

button {
	display: inline;
	border-radius: 10px;
	border: 1px solid white;
	background-color: #38e772;
	color: #FFFFFF;
	font-size: 14px;
	font-weight: bold;
	padding: 12px 45px;
	letter-spacing: 1px;
	text-transform: uppercase;
	transition: transform 80ms ease-in;
}
button:hover{
	color: green;
	background-color: white;
}

.form-container {
	
	top: 0;
	height: 100%;
	transition: all 0.6s ease-in-out;
    left: 0;
	width: 100%;
	z-index: 2;
}
input {
	background-color: white;
	border: 1px solid white;
	border-radius: 5px;
	padding: 12px 15px;
	margin: 8px 0;
	width: 100%;
}
select {
	position: relative;
  	/* font-family: Arial; */
  background-color: transparent;
  padding: 0 1em 0 0;
  margin: 0;
  width: 100%;
  height: 40px;
  /* font-family: inherit;
  font-size: inherit; */
  cursor: inherit;
  line-height: inherit;
  z-index: 1;
  border: 1px solid white;
  color: black;
  padding-left: 10px;

}
.selectWrapper{
  
  border-radius:6px;
  display:inline-block;
  overflow:hidden;
  background:white;
  /* border:0px solid #38e772; */
}
.logout-btn{
    margin-left: 70%;
	margin-bottom: 30px;
}
.circle-wrap {
  margin-top: 20px;
  margin-left: 100px;
  width: 150px;
  height: 150px;
  background: #fefcff;
  border-radius: 50%;
  border: 1px solid #cdcbd0;
}
.circle-wrap .circle .mask,
.circle-wrap .circle .fill {
  width: 150px;
  height: 150px;
  position: absolute;
  border-radius: 50%;
}

.mask .fill {
  clip: rect(0px, 75px, 150px, 0px);
  background-color: #38e772;
}
.circle-wrap .circle .mask {
  clip: rect(0px, 150px, 150px, 75px);
}

.mask.full,
.circle .fill {
  animation: fill ease-in-out 3s;
  transform: rotate(var(--recy));
}

@keyframes fill{
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(var(--recy));
  }
}
.circle-wrap .inside-circle {
  width: 122px;
  height: 122px;
  border-radius: 50%;
  background: #d2eaf1;
  line-height: 120px;
  text-align: center;
  margin-top: 14px;
  margin-left: 14px;
  color: #38e772;
  position: absolute;
  z-index: 100;
  font-weight: 700;
  font-size: 2em;
}

    </style>
    <script>
       function formDisplay(){
            var A = document.getElementById("achievement");
            A.style.display = "none";
            var B = document.getElementById("request");
            B.style.display = "none";
            var T = document.getElementById("formtag"),
            displayValue = "";
            T.style.display = displayValue;
        }

        function closeReq(){
            var A = document.getElementById("achievement");
            A.style.display = "";
            var B = document.getElementById("request");
            B.style.display = "";
            var T = document.getElementById("formtag");
            T.style.display = "none";
        }

        function achive(){
            var C = document.getElementById("achive");
            C.style.display = "";
            var A = document.getElementById("achievement");
            A.style.display = "none";
            var B = document.getElementById("request");
            B.style.display = "none";
            var T = document.getElementById("formtag");
            T.style.display = "none";
        }
    </script>
</head>
<body>
<button class="logout-btn" onclick="window.location.href='index.html'">Logout</button>
    <div class="container">
        <br>
    <h2>WELCOME <br><?php 
    include 'sqlconn.php';
    $email = $_GET["email"];
    $sql = "select * from user where email='$email'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    echo $row['name'];?></h2>




    <button id="request" style="margin-top:50px;" onclick="formDisplay()">Request Pickup</button>
    <div id="formtag" style="display: none;">
    <form class="form-container" action="pickup_process.php" method="POST">
    <input type="text" value=<?php echo "\"" . $_GET["email"] . "\"" ?> name="useremail" readonly hidden>
    
        <label for="Wname" style="margin-bottom:10px;">Select type</label>
        <div class="selectWrapper">
        <select name="wname" id="wname">
            <option value="Computer">Computer</option>
            <option value="Phone">Phone</option>
            <option value="Powerbank">Power Bank</option>
        </select>
        </div><br>
        <label for="qty">Select Quantity</label>
        <input type="number" name="qty" id="qty" placeholder="0" required><br>
        <button type="submit">Submit</button><br>
    </form>
    <button class="backBtn" onclick="closeReq()">Back</button>
    </div>
    <div id="achive" style="display: none;"> 
        <h3 style="margin-top: 50px;">Your Contribution towards Environment</h3>  
        <?php
        $sql1 = "select wname, qty from recycle where cust_email = '$email'";
        $result1 = mysqli_query($conn, $sql1);
        $total = 0;
        while ($row = mysqli_fetch_assoc($result1)) {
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
        
        $sql2 = "select wname, qty from recycle where cust_email = '$email' and type='recycle'";
        $result2 = mysqli_query($conn, $sql2);
        $recycle = 0;
        while ($row = mysqli_fetch_assoc($result2)) {
            if($row['wname'] == "Computer"){
                $cost=10;
            }
            else if($row['wname'] == "Phone"){
                $cost=5;
            }
            else if($row['wname'] == "Powerbank"){
                $cost=2;
            }
            $recycle = $recycle + ($cost*$row['qty']);
        }
        $recy =round(($recycle / $total)* 100);
        $styleper = (((360/100) * $recy)/2)."deg";
        echo "<script>
        document.documentElement.style.setProperty('--recy', '$styleper'); 
              </script>";
        ?>
        <div class="col_sep">
          <div class="recycle_round">
            <h3 style="margin-top: 50px; margin-left: -320px;">Recycled</h3>
            <div class="circle-wrap">
              <div class="circle">
                <div class="mask half">
                  <div class="fill"></div>
                </div>
                <div class="mask full">
                  <div class="fill"></div>
                </div>
                <div class="inside-circle"> <?php echo $recy;?>% </div>
              </div>
            </div>
          </div>
          <div class="decompose_round">

          </div>
        </div>
        


    </div>
    <br>
    <button id="achievement" style="margin-top:50px;" onclick="achive()">Achievements</button>
    </div>

    

</body>
</html>