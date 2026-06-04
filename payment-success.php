
<?php 
if(isset($_GET)){
    
   	?>
		<html>
			<body>
			<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
			<script>
			swal("Thank you!", "Your payment is successful thanks for choosing us for your travel agent!", "success")
			.then(() => {
				window.location.href = "http://localhost/Tourism-Management-System-master-master/index.html";
			});</script>
			</body>
		</html>
		<?php
}
?>
