<!DOCTYPE html>
<html>

<head>
	<title>Admin Found</title>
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
				<li class="nav-item p-1"><a class="active nav-link" href="../index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="../user_booking/user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="../image_gallery.php">IMAGE GALLERY</a>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container mt-5 p-3">
			<div class="row mt-5">
				<div class="col-lg-6 d-block mx-auto p-3 mt-5 text-center">
					<p class="display-6">New Admin Not Created.</p>
					<a href="admin_login.php" class="nav-link"><button class="btn btn-primary d-block mx-auto px-5">Redirect to Admin Login</button></a>
				</div>
			</div>
		</div>
	</div>
	<div style="background-color: #f2f2f2;">

	</div>
</body>

</html>