<!DOCTYPE html>
<html>

<head>
	<title>Hotel Forgot Password</title>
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
			height: 130vh;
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
				<li class="nav-item p-1"><a href="../admin/login.php" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container mt-5 p-3">
			<div class="row">
				<div class="col-lg-6 d-block mx-auto mt-5 p-3 text-center">
					<form method="post" action="admin_found.php">
						<table class="table">
							<tr>
								<td colspan="2">
									<p class="display-4"><b>Hotel Forgot Password</b></p>
								</td>
							</tr>
							<tr>
								<td class="form-label">Enter email</td>
								<td><input class="form-control" type="text" name="email" placeholder="Enter Email" required></td>
							</tr>
							<tr>
								<td class="form-label">Name</td>
								<td><input class="form-control" type="text" name="name" placeholder="Enter name" required></td>
							</tr>
							<tr>
								<td><br></td>
							</tr>
							<tr>
								<td colspan="2"><input class="btn btn-success d-block mx-auto" name="submit" type="submit" value="Submit"></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>