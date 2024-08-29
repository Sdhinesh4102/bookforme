<?php
include('./config.php');
session_start();
if (strlen($_SESSION['id'] == 0)) {
	header('location: logout.php');
} else {
?>

	<!DOCTYPE html>
	<html>

	<head>
		<title>User Room Book</title>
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
				height: 190vh;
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
		function getstate(val) {
			$.ajax({
				type: "POST",
				url: "get_state.php",
				data: 'countryname=' + val,
				success: function(data) {
					$("#state").html(data);
				}
			});
		}

		function getcity(val) {
			$.ajax({
				type: "POST",
				url: "get_state.php",
				data: "statename=" + val,
				success: function(data) {
					$("#city").html(data);
				}
			});
		}

		function gethotel(val) {
			$.ajax({
				type: "POST",
				url: "get_state.php",
				data: "cityname=" + val,
				success: function(data) {
					$("#hotel").html(data);
				}
			})
		}
	</script>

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
					<div class="col-lg-6 d-block mx-auto p-3">
						<table class="table">
							<tr>
								<th colspan="3">
									<p class="display-4 text-center">Room Details</p>
								</th>
							</tr>
							<tr>
								<th>Room Type</th>
								<th>Number of beds</th>
								<th>Price</th>
							</tr>
							<tr>
								<td>Single Bedded</td>
								<td>1</td>
								<td>1000</td>
							</tr>
							<tr>
								<td>Double Bedded</td>
								<td>2</td>
								<td>1800</td>
							</tr>
							<tr>
								<td>Four Bedded</td>
								<td>4</td>
								<td>3000</td>
							</tr>
						</table>
					</div>
				</div>

				<form action="bookroom1.php" method="post">
					<div class="row mt-4">
						<div class="col-lg-6 mx-auto d-block p-3">

							<table class="table">
								<tr>
									<td class="form-label">Select Country</td>
									<td>
										<select required name="country" id="" class="form-control" onchange="getstate(this.value);" required="required">
											<option value="">--Select Country--</option>
											<?php
											$sql1 = "SELECT * FROM country";
											$result1 = mysqli_query($conn, $sql1);
											while ($row1 = mysqli_fetch_array($result1)) { ?>
												<option value="<?php echo htmlentities($row1['countryname']); ?>">
													<?php echo htmlentities($row1['countryname'] . "(" . $row1['countrycode'] . ")"); ?>
												</option>
											<?php } ?>
										</select>
									</td>
								</tr>
								<tr>
									<td class="form-label">Select State</td>
									<td>
										<select name="state" id="state" class="form-control" onchange="getcity(this.value);" required="required">
											<option value="">--Select State--</option>
										</select>
									</td>
								</tr>
								<tr>
									<td>City</td>
									<td>
										<select class="form-control" name="city" id="city" onchange="gethotel(this.value);" required>
											<option value="">--Select City--</option>
										</select>
									</td>
								</tr>
								<tr>
									<td>Hotel Name</td>
									<td>
										<select name="hotel" id="hotel" class="form-control" required>
											<option value="">--Select Hotel--</option>
										</select>
									</td>
								</tr>
								<tr>
									<td class="form-label">Select room type:</td>
									<td>
										<select name="rooms" required class="form-control">
											<option value="">Select</option>
											<option value="Single bed">Single bedded</option>
											<option value="Double bed">Double bedded</option>
											<option value="Four bed">Four bedded</option>
										</select>
									</td>
								</tr>
								<tr>
									<td class="form-label">Enter check-in date:</td>
									<td>
										<input type="date" name="checkin" max="<?php echo $yesterday; ?>" class="form-control">
									</td>
								</tr>
								<tr>
									<td class="form-label">Enter check-out date:</td>
									<td>
										<input type="date" name="checkout" class="form-control">
									</td>
								</tr>
							</table>
						</div>
					</div>
					<div class="row mt-4">
						<div class="col-lg-6 mx-auto d-block p-3">
							<table class="table">
								<tr>
									<th>Features</th>
									<th>Service Cost per day</th>
								</tr>
								<tr>
									<td><input type="checkbox" name="ac" value="on" class="form-check-input"> AC</td>
									<td class="form-check-label">300</td>
								</tr>
								<tr>
									<td><input type="checkbox" name="breakfast" value="on" class="form-check-input"> Breakfast</td>
									<td class="form-check-label">150</td>
								</tr>
								<tr>
									<td><input type="checkbox" name="lunch" value="on" class="form-check-input"> Lunch</td>
									<td class="form-check-label">300</td>
								</tr>
								<tr>
									<td><input type="checkbox" name="snacks" value="on" class="form-check-input"> Evening Snacks</td>
									<td class="form-check-label">120</td>
								</tr>
								<tr>
									<td><input type="checkbox" name="dinner" value="on" class="form-check-input"> Dinner</td>
									<td class="form-check-label">250</td>
								</tr>
								<tr>
									<td><input type="checkbox" name="swimming" value="on" class="form-check-input"> Swimming Pool Access</td>
									<td class="form-check-label">300</td>
								</tr>
								<tr><br></tr>
								<tr>
									<td colspan="2" class="text-center"><input type="submit" value="Submit" class="btn btn-success"></td>
								</tr>
							</table>
						</div>
					</div>
				</form>
			</div>
		</div>

		<!-- start: MAIN JAVASCRIPTS -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
	</body>

	</html>

<?php } ?>