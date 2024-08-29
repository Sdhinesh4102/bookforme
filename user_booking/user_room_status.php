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
		<title>User Room Status</title>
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

			.col-lg-8 {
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
					<li class="nav-item pt-2">
						<p class="nav-link"><?php echo $_SESSION['name']; ?></p>
					</li>
				</ul>
			</nav>

			<div class="container mt-5 p-3">
				<div class="row mt-4 p-3">
					<div class="col-lg-8 d-block mx-auto">
						<table class="table">
							<tr>
								<td colspan="7">
									<p class="display-4 text-center"><b>Room Booking Status</b></p>
								</td>
							<tr>
								<th>Booking ID</th>
								<th>Name</th>
								<th>Room Type</th>
								<th>Check-in Date</th>
								<th>Check-out Date</th>
								<th>Room Status</th>
								<th>Price</th>
							</tr>
							<tr>
								<?php
								$sql = "SELECT * from user_room_book where userid ='" . $_SESSION['id'] . "'";
								$result = mysqli_query($conn, $sql);
								while ($row = mysqli_fetch_array($result)) {
								?>
									<td><?php echo $row['book_id']; ?></td>
									<td><?php echo $row['name']; ?></td>
									<td><?php echo $row['room_type']; ?></td>
									<td><?php echo $row['checkin']; ?></td>
									<td><?php echo $row['checkout']; ?></td>
									<td><?php echo $row['status']; ?></td>
									<td><?php echo $row['price']; ?></td>
							</tr><?php
								}
								mysqli_free_result($result);
									?>
						</table>

						<div class="row mt-4 p-3">
							<div class="col-lg-12 d-block mx-auto">
								<table class="table">
									<tr>
										<td>
											Enter Booking ID:
										</td>
										<td>
											<form action="user_cancel_room.php" method="post">
												<input type="number" class="form-control" name="book_id" required>
										</td>
										<td>
											<button type="submit" class="btn btn-success">Cancel Booking</button>
										</td>
										</form>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</body>

	</html>
<?php } ?>