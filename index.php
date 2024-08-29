<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Book For Me</title>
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
		}

		.container {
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

		.carousel{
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
				<li class="nav-item p-1"><a class="active nav-link" href="index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="./hotel/admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="./user_booking/user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="./admin/login.php" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>

		<div class="container mt-3 p-4">
			<div class="row">
				<div class="col-lg-12">
					<div id="demo" class="carousel slide" data-bs-ride="carousel">

						<!-- Indicators/dots -->
						<div class="carousel-indicators">
							<button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
							<button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
							<button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
						</div>

						<!-- The slideshow/carousel -->
						<div class="carousel-inner">
							<div class="carousel-item active">
								<img src="./Images/1.jpg" class="d-block w-100">
								<div class="carousel-caption">
									<p>ENJOY THE DREAM EXPERIENCE</p>
								</div>
							</div>
							<div class="carousel-item">
								<img src="./Images/2.jpg" class="d-block w-100">
								<div class="carousel-caption">
									<p>ENJOY THE DREAM EXPERIENCE</p>
								</div>
							</div>
							<div class="carousel-item">
								<img src="./Images/3.jpg" class="d-block w-100">
								<div class="carousel-caption">
									<p>SAVOUR EVERY SERVE, EVERY SERVICE</p>
								</div>
							</div>
						</div>

						<!-- Left and right controls/icons -->
						<button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
							<span class="carousel-control-prev-icon"></span>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
							<span class="carousel-control-next-icon"></span>
						</button>
					</div>
				</div>
			</div>

			<div class="row mt-4">
				<div class="col-lg-12 col-sm-12 d-block mx-auto mt-4">
					<a class="nav-link text-center" href="./user_booking/user_login.php"><button class="btn btn-primary text-uppercase" value="RESERVE A ROOM">Reserve a Room</button></a><br>
				</div>
			</div>

			<div class="row mt-4">
				<div class="col-lg-12 col-sm-12">
					<p class="display-6 text-center">Experience a good stay, enjoy fantastic offers</h2>
					<p class="display-6 text-center">Find our friendly welcoming reception</h2>
				</div>
			</div>

			<div class="row mt-4">
				<div class="col-lg-12 mt-4">
					<p class="h1 text-center">OUR ROOMS</p>
				</div>
			</div>


			<div class="row mt-4">
				<div class="col-lg-4">
					<div class="card">
						<div class="card-body">
							<img src="images/1.jpg" alt="Snow" style="width:100%">
						</div>
						<div class="card-footer text-center">
							<h3>Deluxe Room</h3>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="card">
						<div class="card-body">
							<img src="images/2.jpg" alt="Forest" style="width:100%">
						</div>
						<div class="card-footer text-center">
							<h3>Executive Room</h3>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="card">
						<div class="card-body">
							<img src="images/3.jpg" alt="Mountains" style="width:100%">
						</div>
						<div class="card-footer text-center">
							<h3>Standard Room</h3>
						</div>
					</div>
				</div>
			</div>

			<div class="row mt-5">
				<div class="col-lg-6 mx-auto">
					<h2 class="h1 text-center">Contact Us</h2>
					<form action="">
						<div class="mb-3 mt-3">
							<div class="form-label">Name</div>
							<input type="text" class="form-control" placeholder="Enter your Name" name="name" required>
						</div>
						<div class="mb-3">
							<div class="form-label">Email</div>
							<input type="email" class="form-control" name="email" placeholder="Enter your email" required>
						</div>
						<div class="mb-3">
							<div class="form-label">Mobile Number</div>
							<input type="phone" class="form-control" name="phno" placeholder="Enter your Mobile Number" required>
						</div>
						<div class="mb-3">
							<div class="form-label">Feedback</div>
							<textarea name="feedback" id="" class="form-control" placeholder="Enter your feedback" required></textarea>
						</div>
						<div class="mb-3 text-center">
							<input type="submit" class="btn btn-success" value="Submit" name="submit">
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>