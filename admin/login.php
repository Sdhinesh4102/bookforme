<!DOCTYPE html>
<html>

<head>
	<title>Admin Login</title>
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
			height: 100vh;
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
				<li class="nav-item p-1"><a class="nav-link" href="../hotel/admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="../user_booking/user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container p-3">
			<div class="row">
				<div class="col-lg-6 d-block mx-auto mt-5 p-5">
					<form action="" method="post">
						<table class="table">
							<tr>
								<td colspan="2">
									<p class="display-4 text-center"><b>Admin Login</b></p>
								</td>
							</tr>
							<tr>
								<td class="form-label">Email</td>
								<td><input class="form-control" type="email" name="email" placeholder="Enter Email" value="" required></td>
							</tr>
							<tr>
								<td class="form-label">Password</td>
								<td><input class="form-control" type="password" name="password" placeholder="Enter password" value="" required></td>
							</tr>
							<tr>
								<td colspan="2"><input class="btn btn-success d-block mx-auto px-5" name="submit" type="submit" value="Login"></td>
							</tr>
						</table>
					</form>
					<table class="table">
						<tr>
							<td colspan="2" class="h6 text-center"><b>Unable to Login</b></td>
						</tr>
						<tr>
							<td colspan="2"><a href="forgot_pwd.php" class="nav-link"><button type="button" class="btn btn-primary d-block mx-auto">Forgot Password</button></a></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>

</html>

<?php
include('./config.php');
session_start();
error_reporting(0);
if (isset($_POST['submit'])) {
	$email = $_POST['email'];
	$password = $_POST['password'];
	$sql = "SELECT * from admin where email = '$email' and password='$password'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	if ($row > 0) {
		if ($email == $row['email'] && $password == $row['password']) {
			$_SESSION['name'] = $_row['name'];
			$_SESSION['id'] = $row['id'];
			header("Location: admin_view.php");
		} else {
			echo '<script> alert("Hotel not found"); </script>';
		}
	}
	mysqli_free_result($result);
}
?>