<!DOCTYPE html>
<html>

<head>
	<title>Hotel SignUp</title>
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
			background-image: url('./Images/background.jpg');
			background-repeat: no-repeat;
			background-size: cover;
			height: 132vh;
		}

		.col-lg-6 {
			background-color: rgba(238, 240, 242, 0.9);
			border-radius: 15px;
		}

		nav {
			background-color: rgba(238, 240, 242, 0.9);
		}

		nav ul li a:hover {
			transform: scale(1.3);
			transition: all 0.3s ease;
		}

		.btn:hover {
			transform: scale(1.3);
			transition: all 0.3s ease;
		}
	</style>
</head>

<body>
	<div class="container-fluid">
		<nav class="navbar">
			<div class="nav pt-2 px-5">
				<b>
					<p href="#" class="navbar-brand h1">Book For Me</p>
				</b>
			</div>


			<ul class="nav mx-5">
				<li class="nav-item p-1"><a class="active nav-link" href="index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="../user_booking/user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container mt-5 p-3">
			<div class="row">
				<div class="col-lg-6 d-block mx-auto p-3">
					<form action="" method="post">
						<table class="table text-center">
							<tr>
								<td colspan="2">
									<p class="display-4"><b>Hotel SignUp</b></p>
								</td>
							</tr>
							<tr>
								<td class="form-label">Hotel Name:</td>
								<td><input class="form-control" type="text" name="hotelname" placeholder="Enter Hotel Name" required></td>
							</tr>
							<tr>
								<td class="form-label">Owner Name</td>
								<td><input type="text" class="form-control" name="ownername" placeholder="Enter Owner Name" required></td>
							</tr>
							<tr>
								<td class="form-label">Phone Number</td>
								<td><input type="text" class="form-control" name="phone" placeholder="Enter Phone Number" required></td>
							</tr>
							<tr>
								<td class="form-label">Email</td>
								<td><input type="email" class="form-control" name="email" placeholder="Enter Email" required></td>
							</tr>
							<tr>
								<td class="form-label">Password</td>
								<td><input class="form-control" type="password" name="password" placeholder="Enter Password" required></td>
							</tr>
							<tr>
								<td class="form-label">Confirm Password</td>
								<td><input type="password" class="form-control" name="cpassword" placeholder="Enter Confirm Password" required></td>
							</tr>
							<tr>
								<td class="form-label">Address</td>
								<td><textarea name="address" id="" class="form-control" placeholder="Enter Address" required></textarea></td>
							</tr>
							<tr>
								<td class="form-label">City</td>
								<td><input type="text" class="form-control" name="city" placeholder="Enter city" required></td>
							</tr>
							<tr>
								<td class="form-label">State</td>
								<td><input type="text" class="form-control" name="state" placeholder="Enter state" required></td>
							</tr>
							<tr>
								<td class="form-label">Country</td>
								<td><input type="text" name="country" class="form-control" placeholder="Enter Country" required></td>
							</tr>
							<tr>
								<td colspan="2"><input class="btn btn-success d-block mx-auto px-5" name="submit" type="submit" value="Submit"></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>

<?php
	include('./config.php');
	if (isset($_POST['submit'])) {
		$hotelname = $_POST['hotelname'];
		$ownername = $_POST['ownername'];
		$phone = $_POST['phone'];
		$email = $_POST['email'];
		$password = $_POST['password'];
		$cpassword = $_POST['cpassword'];
		$address = $_POST['address'];
		$city = $_POST['city'];
		$state = $_POST['state'];
		$country = $_POST['country'];

		if ($password == $cpassword) {
			$query = "INSERT INTO hotel(hotelname, ownername, phone, email, password, address, city, state, country) values('$hotelname', '$ownername', '$phone', '$email', '$password', '$address', '$city', '$state', '$country')";
			$sql = mysqli_query($conn, $query);
			if($sql == TRUE){
				echo '<script> alert("Hotel is Created"); </script>';
			}
			else{
				echo '<script> alert("Hotel is not Created"); </script>';
			}
		} else {
			echo '<script> alert("Password not match"); </script>';
		}
	}

	?>
