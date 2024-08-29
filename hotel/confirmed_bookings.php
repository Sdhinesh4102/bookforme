<?php
include('./config.php');
session_start();
if(strlen($_SESSION['id']==0)){
	header('Location: logout.php');
}
else{
?>

<!DOCTYPE html>
<html>

<head>
	<title>Admin Confirm Booking</title>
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
			<div class="nav pt-1 mx-5">
				<b>
					<p class="h3"><?php echo $_SESSION['name']; ?></p>
				</b>
			</div>

			<ul class="nav mx-5">
				<li class="nav-item"><a class="nav-link active" href="admin_view.php">Rooms Info</a></li>
				<li class="nav-item"><a class="nav-link" href="add_room_admin.php">Add Room</a></li>
				<li class="nav-item"><a class="nav-link" href="remove_room_admin.php">Remove Rooms</a></li>
				<li class="nav-item"><a class="nav-link" href="admin_room_status.php">Booking Requests</a></li>
				<li class="nav-item"><a class="nav-link" href="confirmed_bookings.php">Confirmed Bookings</a></li>
				<li class="nav-item"><a class="nav-link" href="booking_history.php">Booking History</a></li>
				<li class="nav-item"><a href="update_profile.php" class="nav-link">Update Profile</a></li>
				<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
			</ul>
		</nav>
		<div class="container mt-5 p-3">
			<div class="row">
				<div class="col-lg-6 d-block mx-auto p-3">
					<table class="table text-center">
						<tr>
							<td colspan="6">
								<p class="display-4"><b>Confirmed Bookings</b></p>
							</td>
						<tr>
							<th>Booking ID</th>
							<th>Name</th>
							<th>Room Type</th>
							<th>Check-in Date</th>
							<th>Check-out Date</th>
							<th>Price</th>
						</tr>
						<tr>
							<?php
							$sql1 = "SELECT * from user_room_book WHERE hotelid='".$_SESSION['id']."' and status='confirmed'";
							if ($result = mysqli_query($conn, $sql1)) {
								while ($row = mysqli_fetch_array($result)) {
							?>
									<td><?php echo $row['book_id']; ?></td>
									<td><?php echo $row['name']; ?></td>
									<td><?php echo $row['room_type']; ?></td>
									<td><?php echo $row['checkin']; ?></td>
									<td><?php echo $row['checkout']; ?></td>
									<td><?php echo $row['price']; ?></td>
						</tr><?php
								}
								mysqli_free_result($result);
							} ?>
					</table>
					<table class="table text-center">
						<tr>
							<th colspan="2" class="display-6">Modify Stay</th>
						</tr>
						<tr>
							<td colspan="1">Enter Booking ID:</td>
							<td colspan="2">
								<form action="admin_modify_room.php" method="post">
									<input class="form-control" type="number" name="book_id" required>
							</td>
						</tr>
						<tr>
							<td colspan="1" class="form-label">Enter new CheckOut date:</td>
							<td colspan="2">
								<input type="date" class="form-control" name="checkout" required>
							</td>
						</tr>
						<tr>
							<td colspan="3"><button type="submit" class="btn btn-success d-block mx-auto px-5">Change</button>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>

</html>
<?php }?>