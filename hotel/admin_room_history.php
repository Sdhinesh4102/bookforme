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
	<title>Admin Room History</title>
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
			height: 130vh;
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

<script>
	function submitForm(action) {
		document.getElementById('columnarForm').action = action;
		document.getElementById('columnarForm').submit();
	}
</script>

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
					<?php
					$bid = $_POST["book_id"];
					$sql = "SELECT * FROM user_room_book WHERE hotelid='".$_SESSION['id']."' and book_id='$bid'";
					$result = mysqli_query($conn, $sql);
					$row = mysqli_fetch_array($result);
					?>
					<table class="table text-center">
						<tr>
							<th colspan="2" class="display-4">Booking History</th>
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
							<td colspan="2"><a href="booking_history.php" class="nav-link"><button class="btn btn-danger d-block mx-auto">Back</button></a></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>

</body>

</html>
<?php }?>