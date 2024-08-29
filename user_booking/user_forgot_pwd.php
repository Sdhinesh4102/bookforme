<!DOCTYPE html>
<html>

<head>
	<title>User Forgot Password</title>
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
	<?php $email = 0;
	$dob = 0;
	?>



	<div class="container-fluid">
		<nav class="navbar">
			<div class="nav pt-2 px-5">
				<b>
					<p href="#" class="navbar-brand h1">Book For Me</p>
				</b>
			</div>


			<ul class="nav mx-5">
				<li class="nav-item p-1"><a class="active nav-link" href="../index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="../admin/login.php" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="image_gallery.php">IMAGE GALLERY</a>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container mt-5 p-3">
			<div class="row mt-5 d-block mx-auto">
				<div class="col-lg-6 d-block mx-auto p-5">
					<table class="table">
						<tr>
							<td colspan="2">
								<p class="display-4 text-center mb-4"><b>Forgot Password</b></p>
							</td>
						</tr>
						<form action="user_found.php" method="post">
							<tr">
								<td>
									<p>Enter User Email address:</p>
								</td>
								<td><input class="form-control" type="email" name="email" placeholder="Enter email address" required></td>
							</tr>
							<tr>
								<td>
									<p>Enter Date Of Birth:</p>
								</td>
								<td> <input class="form-control" type="date" name="dob" required></td>
							</tr>
							<tr>
								<td colspan="2"><input class="btn btn-success d-block mx-auto" type="submit" value="Recover Password"></td>
							</tr>
						</form>
					</table>
				</div>
			</div>
		</div>
	</div>

</body>

</html>