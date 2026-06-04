
<?php 
if(isset($_GET)){
    
   	?>
		<html>
			<body>
			<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
			<script>
			swal("SORRY!", " Your payment is unsuccessful thanks for your time plese try again latter !", "error")
			.then(() => {
				window.location.href = "http://localhost/Tourism-Management-System-master-master/index.html";
			});</script>
			</body>
		</html>
		<?php
}
?>
