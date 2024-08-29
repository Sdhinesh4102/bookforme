<?php
include('./config.php');
session_start();
if (strlen($_SESSION['id'] == 0)) {
	header('Location: logout.php');
} else {
?>

	<!DOCTYPE html>
	<html>

	<head>
		<title>Confirm Room Book</title>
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
					<p class="nav-link"><?php echo $_SESSION['name']; ?></p>
					</li>
				</ul>
			</nav>
			<div class="container mt-5 p-3">
				<div class="row mt-5">
					<div class="col-lg-6 text-center d-block mx-auto mt-5 p-3">
						<p>Room Booking Request is submitted successfully!</p>
						<p>Now wait for the Admin to confirm the request.</p>
						<p>Click Next to get redirected to home page </p>
						<a href="user_view.php" class="btn btn-primary px-5">Next</a>
					</div>
				</div>
			</div>
		</div>
	</body>

	</html>

<?php } ?>