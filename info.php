<?php
include_once('infop.php');
if(isset($_POST['goa'])) {
	$que="SELECT * FROM information WHERE pname='Goa'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['kerala'])) {
	$que="SELECT * FROM information WHERE pname='Kerala'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['mysore'])) {
	$que="SELECT * FROM information WHERE pname='Mysore'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['ladakh'])) {
	$que="SELECT * FROM information WHERE pname='Ladakh'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['agra'])) {
	$que="SELECT * FROM information WHERE pname='Taj Mahal'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['india_gate'])) {
	$que="SELECT * FROM information WHERE pname='India Gate'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['hampi'])) {
	$que="SELECT * FROM information WHERE pname='Hampi'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['rajasthan'])) {
	$que="SELECT * FROM information WHERE pname='Rajasthan'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['manali'])) {
	$que="SELECT * FROM information WHERE pname='Manali'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['srinagar'])) {
	$que="SELECT * FROM information WHERE pname='Srinagar'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['amritsar'])) {
	$que="SELECT * FROM information WHERE pname='Amritsar'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['jogfalls'])) {
	$que="SELECT * FROM information WHERE pname='Jog Falls'";
	$result = mysqli_query($db, $que);
}
if(isset($_POST['search_p'])) {
	$search = $_POST['search_p'];
	$que="SELECT * FROM information WHERE pname='$search'";
	$result = mysqli_query($db, $que);
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="css/info.css">
	<title>Information</title>

<style>
	
*{
  margin: 0px;
  padding: 0px;
  box-sizing: border-box;
  font-family: sans-serif;
}
body{
  background-color: #f0f0f0;
}
.card-container{
 justify-content: center; 
  display: flex;
  flex-wrap:wrap;
  margin-top: 100px;
}
.card{
  width: 375px;
  background-color: #f0f0f0;
  border-radius: 8px;
overflow: hidden; 
  box-shadow: 0px 2px 4px rgba(0,0,0,0.2);
  margin: 10px;
} 
.card img{
	width: 100%;
	height: auto;
}
.card-content{
	padding: 16px;
}
.card-content h3{
	font-size: 28px;
	margin-bottom: 8px;
	
}
.card-content p{
	color: #666;
	font-size: 15px;
	line-height: 1.3;
}
.card-content .btn{
	display: inline-block;
	padding: 8px 16px;
	background-color: #333;
	text-decoration: 4px;
	border-radius: 4px;
	margin-top: 16px;
	color: #fff;
}

*{
  margin: 0px;
  padding: 0px;
  box-sizing: border-box;
  font-family: sans-serif;
}
body{
  background-color: #f0f0f0;
}
.hotel{
 justify-content: center; 
display: flex; 
  flex-wrap:wrap;
  margin-top: 100px;
}
.card2{
  width: 375px;
  background-color: #f0f0f0;
  border-radius: 8px;
overflow: hidden; 
  box-shadow: 0px 2px 4px rgba(0,0,0,0.2);
  margin: 10px;
} 
.card2 img{
	width: 100%;
	height: auto;
}
.contented{
	padding: 16px;
}
.content0 h3{
	font-size: 28px;
	margin-bottom: 8px;
	
}
.content0 p{
	color: #666;
	font-size: 15px;
	line-height: 1.3;
}
.content0 .btn{
	display: inline-block;
	padding: 8px 16px;
	background-color: #333;
	text-decoration: 4px;
	border-radius: 4px;
	margin-top: 16px;
	color: #fff;
}


*{
  margin: 0px;
  padding: 0px;
  box-sizing: border-box;
  font-family: sans-serif;
}
body{
  background-color: #f0f0f0;
}
.nonac{
 justify-content: center; 
  display: flex; 
  flex-wrap:wrap;
  margin-top: 100px;
}
.card3{
  width: 375px;
  background-color: #f0f0f0;
  border-radius: 8px;
overflow: hidden; 
  box-shadow: 0px 2px 4px rgba(0,0,0,0.2);
  margin: 10px;
}
.card3 img{
	width: 100%;
	height: auto;
} 
.content1{
	padding: 16px;
}
.content1 h3{
	font-size: 28px;
	margin-bottom: 8px;
	
}
.content1 p{
	color: #666;
	font-size: 15px;
	line-height: 1.3;
}
.content1 .btn{
	display: inline-block;
	padding: 8px 16px;
	background-color: #333;
	text-decoration: 4px;
	border-radius: 4px;
	margin-top: 16px;
	color: #fff;
}
  
		
</style>	



</head>
<body>
	<div class="main">
	    <ul>
	      <ul class="list">
	        <li class="logo"><a href="index.html"><img src="earth-globe.png" alt="Logo" style="width:36px;height:36px"></a></li>
	        <div class="search">
                <form method="POST" action="info.php">
                  <input type="text" name="search_p" placeholder="Search.." size="50">
              
                  <input type="image" name="submit_p" src="search_icon.png" alt="Search image" style="width:22;height:22; margin-left: 35px;">
                </form>
            </div>
	      </ul>
	      <ul class="list2">
	        <li><a href="index.html">Home</a></li>
	        <li><a id="long" href="destination.html">Destination</a></li>
	        <li><a href="gallery.html">Gallery</a></li>
	        <li><a href="signup.html">Sign Up</a></li>
	        <li><a href="feedback.html">Feedback</a></li>
	      </ul>
	    </ul>
	</div>
	<div class="hedder">
		<h1>Place Information</h1>
	</div>
	<div class="container">
		<div class="description-container" style="border: 1px solid black;">
			<div class="box1">
				<?php
					while($rows = mysqli_fetch_assoc($result))
					{
				?>
				<img src="<?php echo $rows['pi_main']; ?>" alt="Taj Mahal Image" style="width: auto;height: 302px;">
			</div>
			<div class="description">
				<h1><?php echo $rows['pname']; ?><h1>
				<p style="text-align: justify;"><?php echo $rows['pdescription']; ?></p>
				<!-- <p style="color:red; top: -10px;" >Package: <?php echo $rows['package']; ?> Rs</p> -->
			</div>
			<a href="booking.html" style="top: -20px; float: right; margin-right: 27%;">Book Tour</a>
		</div>
		<div class="image-container" style="border: 1px solid black">
			<div class="box">
		        <div class="imgBox">
		          <img src="<?php echo $rows['pi1']; ?>" alt="Taj Mahal Image" style="width: auto;height: 270px;">
		        </div>
	        </div>
	      <div class="box">
	        <div class="imgBox">
	          <img src="<?php echo $rows['pi2']; ?>" alt="Taj Mahal Image" style="width: auto;height: 270px;">
	        </div>
	      </div>
	      <div class="box">
	        <div class="imgBox">
	          <img src="<?php echo $rows['pi3']; ?>" alt="Taj Mahal Image" style="width: auto;height: 270px;">
	        </div>
	        	<?php
					}
				?>
				
	      </div>
		</div>
	</div>




	<div class="card-container">
		<div class="card">
			<img src="images/destination/hotel room1.jpg">
			<div class="card-content">
				<h3>5-Star package</h3>
				<p>you can know more information about our 5-Star packages by clickin read more button</p>
				<a href="5star package.php" class="btn">Read More</a>
			</div>
		</div>
	</div>
	
	

	<!-- <div class="hotel">
		<div class="card2">
			<img src="images/destination/hotel room1.jpg">
			<div class="content0">
				<h3>2-Star package<h3>
				<p>you can know more information about our 2-Star packages by clickin read more button</p>
				<a href="2star package.php" class="btn">Read More</a>

			</div>
		</div>
	</div> -->


	<div class="nonac">
		<div class="card3">
			<img src="images/destination/mainbedroom.png">
			<div class="content1">
				<h3>2-Star package</h3>
				<p>you can know more information about our 2-Star packages by clickin read more button</p>
				<a href="2star package.php" class="btn">Read More</a>
			</div>
		</div>
	</div>

	<div class="nonac">
		<div class="card3">
			<img src="images/destination/mainbedroom1.jpg">
			<div class="content1">
				<h3> NonAC package</h3>
				<p>you can know more information about our NonAC packages by clickin read more button</p>
				<a href="nonAC package.php" class="btn">Read More</a>
			</div>
		</div>
	</div>

</body>
</html>