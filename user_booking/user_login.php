<!DOCTYPE html>
<html>

<head>
	<title>User Login</title>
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
			background-image: url('./Images/A3.jpg');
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

		.col-lg-6{
			background-color: rgba(238, 240, 242, 0.9);
			border-radius: 15px;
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
				<li class="nav-item p-1"><a class="active nav-link" href="../index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="../hotel/admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="../admin/login.php" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>

		<div class="container d-block mx-auto m-5">
			<div class="row mt-4">
				<div class="col-lg-6 mx-auto d-block p-5">
					<p class="text-center display-4">User Login</p>
					<form action="./user_logged_in.php" method="post">
						<label for="phone" class="form-label mb-2">Phone Number</label>
						<input type="text" name="phone" class="form-control mb-4" required>
						<label for="Password" class="form-label mb-2">Password</label>
						<input type="password" name="password" class="form-control mb-4" required>
						<input type="submit" class="btn btn-success mx-auto d-block px-5" value="Login" name="submit">
					</form>
					<a href="user_signup.php" class="nav-link text-center mt-4"><button type="button" class="btn btn-primary">SignUp</button></a>
					<a href="user_forgot_pwd.php" class="nav-link text-center"><button type="button" class="btn btn-primary">Forgot Password</button></a>
				</div>
			</div>
			<div class="row mt-4 mx-auto">

			</div>
		</div>
	</div>
</body>

</html>