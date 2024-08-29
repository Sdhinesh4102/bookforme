<?php
include('./config.php');
session_start();
if(strlen($_SESSION['id']==0)){
	header('location: logout.php');
}
else
{
?>
<!DOCTYPE html>
<html>

<head>
	<title>User Signed In</title>
	<link rel="stylesheet" href="./scss/css/bootstrap.min.css">
	<link rel="stylesheet" href="./scss/js/bootstrap.min.js">
	<style>
		* {
			font-family: "Montserrat", sans-serif;
			font-optical-sizing: auto;
			font-weight: 400;
			font-style: normal;
		}

		.container-fluid {
			background-image: url('./Images/3.jpg');
			background-repeat: no-repeat;
			background-size: cover;
			height: 100vh;
		}

		nav {
			background-color: rgba(238, 240, 242, 0.9);
		}

		.btn:hover {
			transform: scale(1.3);
			transition: all 0.3s ease;
		}

		nav ul li a:hover {
			transform: scale(1.2);
			transition: all 0.3s ease;
		}

		.col-lg-6 {
			background-color: rgba(238, 240, 242, 0.9);
			border-radius: 15px;
		}
	</style>
</head>

<body>
	<?php
	$sql = "SELECT * from user_login where id = '".$_SESSION['id']."'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result); ?>

	<div class="container-fluid">
		<nav class="navbar">
			<div class="nav pt-1 px-5">
				<b>
					<p class="h3">Book For Me</p>
				</b>
			</div>

			<ul class="nav mx-5">
				<li class="nav-item pt-2"><a class="nav-link active" href="user_view.php">My Info</a></li>
				<li class="nav-item pt-2"><a class="nav-link" href="bookroom.php">Book A Room</a></li>
				<li class="nav-item pt-2"><a class="nav-link" href="user_room_status.php">Show Booking Status</a></li>
				<li class="nav-item pt-2"><a class="nav-link" href="user_payment.php">Payment</a></li>
				<li class="nav-item pt-2"><a class="nav-link" href="user_booking_history.php">Booking History</a></li>
				<li class="nav-item pt-2"><a href="update_profile.php" class="nav-link">Update Profile</a></li>
				<li class="nav-item pt-2"><a class="nav-link" href="logout.php">Logout</a></li>
				<li class="nav-item pt-2">
					<p class="nav-link"><?php echo $row['name']; ?></p>
				</li>
			</ul>
		</nav>

		<div class="container mt-5 p-3">
			<div class="col-lg-6 mt-5 p-5 d-block mx-auto">
				<table class="table">
					<tr>
						<td colspan="2">
							<p class="display-4 text-center">Welcome <?php echo $_SESSION['name'];?></p>
						</td>
					<tr>
						<td><b>Name: </b></td>
						<td><?php echo $row['name'] ?><br></td>
					</tr>
					<tr>
						<td><b>Phone number: </b></td>
						<td><?php echo $row['phone'] ?><br></td>
					</tr>
					<tr>
						<td><b>Email address: </b></td>
						<td><?php echo $row['email'] ?><br></td>
					</tr>
					<tr>
						<td><b>Date of birth: </b></td>
						<td><?php echo $row['dob'] ?><br></td>
					</tr>
					<tr>
						<td><b>ID Proof: </b></td>
						<td><?php echo $row['idproof'] ?><br></td>
					</tr>
				</table>
			</div>
		</div>

	</div>
</body>

</html>
<?php }?>