<?php
include('./config.php');
session_start();
if (strlen($_SESSION['id'] == 0)) {
	header("Location: logout.php");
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
				height: 140vh;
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
					<li class="nav-item pt-2">
						<p class="nav-link"><?php echo $_SESSION['name']; ?></p>
					</li>
				</ul>
			</nav>
			<div class="container mt-5 p-3">
				<div class="row">
					<div class="col-lg-6 d-block mx-auto p-5">
						<?php
						$bid = $_POST["book_id"];
						$sql = "SELECT * FROM user_room_book where book_id='$bid'";
						$result = mysqli_query($conn, $sql);
						$row = mysqli_fetch_array($result);
						?>
						<table class="table">
							<tr>
								<th colspan="2" class="display-4 text-center">Booking History</th>
							</tr>
							<tr>
								<td>Booking ID: </td>
								<td><?php echo $row['book_id']; ?></td>
							</tr>
							<tr>
								<td>Name: </td>
								<td><?php echo $row['name']; ?></td>
							</tr>
							<tr>
								<td>Room Type: </td>
								<td><?php echo $row['room_type']; ?></td>
							</tr>
							<tr>
								<td>Check In Date: </td>
								<td><?php echo $row['checkin']; ?></td>
							</tr>
							<tr>
								<td>Check Out Date: </td>
								<td><?php echo $row['checkout']; ?></td>
							</tr>
							<tr>
								<td>Days of Stay: </td>
								<td><?php echo $row['days']; ?></td>
							</tr>
							<tr>
								<td>Total Bill Amount: </td>
								<td><?php echo $row['price']; ?></td>
							</tr>
							<tr>
								<td>AC: </td>
								<td><?php if (strcmp($row['ac'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Breakfast: </td>
								<td><?php if (strcmp($row['breakfast'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Lunch: </td>
								<td><?php if (strcmp($row['lunch'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Snacks: </td>
								<td><?php if (strcmp($row['snacks'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Dinner: </td>
								<td><?php if (strcmp($row['dinner'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Swimming: </td>
								<td><?php if (strcmp($row['swimming'], "true") == 0) {
										echo "YES";
									} else {
										echo "NO";
									} ?></td>
							</tr>
							<tr>
								<td>Hotel:</td>
								<td><?php
									$sql2 = "SELECT * FROM hotel where id='" . $row['hotelid'] . "'";
									$result2 = mysqli_query($conn, $sql2);
									while ($row2 = mysqli_fetch_array($result2)) {
										echo $row2['hotelname']; ?></td>
							</tr>
							<tr>
								<td>City:</td>
								<td><?php echo $row2['city']; ?></td>
							</tr>
							<tr>
								<td>State:</td>
								<td><?php echo $row2['state']; ?></td>
							</tr>
							<tr>
								<td>Country</td>
								<td><?php echo $row2['country'];
									} ?></td>
							</tr>
							<tr>
								<td colspan="2"><a href="user_booking_history.php" class="nav-link"><button class="btn btn-success d-block mx-auto px-5">Back</button></a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>

	</body>

	</html>
<?php } ?>