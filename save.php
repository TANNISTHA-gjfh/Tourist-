<?php

$con=mysqli_connect('localhost','root','','travel'); # remove 5102003 and give ''


$firstname=$_POST['fname'];
$password=$_POST['password'];
$email=$_POST['email'];
$city=$_POST['city'];
$phone=$_POST['phone'];


$sql="INSERT INTO `customer`(`id`,`fname`,`password`,`email`,`city`,`phone`) VALUES (0,'$firstname','$password','$email','$city','$phone')";
$result = mysqli_query($con,$sql);

if($result)
{
	if($firstname=="admin" && $password == "ad123"){
		header("location:admin.php");

	}
	else{
		?>
		<html>
			<body>
			<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
			<script>
			swal("Hoorah!", "Your account is created!", "success")
			.then(() => {
				window.location.href = "http://localhost/Tourism-Management-System-master-master/index.html";
			});</script>
			</body>
		</html>
		<?php
	}
}
else{
	$que = "SELECT `fname` FROM `customer` WHERE fname='$firstname'";
	$result = mysqli_query($con,$que);
	if($result){
		?>
		<script type="text/javascript">
			alert("username already taken");
		</script>
		<?php
	}
}

?>
