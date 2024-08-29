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
	<title>Admin Remove Rooms</title>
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
				<div class="col-lg-6 d-block mx-auto mt-5 p-3">
					<?php
					$sql = "SELECT * from rooms_count where hotelid='".$_SESSION['id']."'";
					$result = mysqli_query($conn, $sql); ?>
					<table class="table text-center">
						<tr>
							<th colspan="4">
								<p class="display-4 text-center">Remove Rooms</p>
							</th>
						</tr>
						<tr>
							<th>Room Type</th>
							<th>Available Rooms</th>
							<th>Occupied Rooms</th>
							<th>Price</th>
						</tr>
						<?php
						while ($row = mysqli_fetch_array($result)) {	?>
							<tr>
								<td><?php echo $row['room_type']; ?></td>
								<td><?php echo $row['available_rooms']; ?></td>
								<td><?php echo $row['occupied_rooms']; ?></td>
								<td><?php echo $row['price'];
								} ?></td>
							</tr>
					</table>
					<form action="admin_room_removed.php" method="post">
						<table class="table text-center">
							<tr>
								<td class="form-label"><b>Select room type:</td>
								<td>
									<select name="rooms" class="form-control" required>
										<option value="">Select</option>
										<option value="Single bed">Single bedded</option>
										<option value="Double bed">Double bedded</option>
										<option value="Four bed">Four bedded</option>
									</select>
								</td>
							</tr>
							<tr>
								<td class="form-label">Enter number of rooms to remove:</td>
								<td><input type="number" class="form-control" min="0" name="noofrooms" id="rooms" required></td>
							</tr>
						</table>
						<input type="submit" class="btn btn-success d-block mx-auto" value="Submit">
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>
<?php }?>