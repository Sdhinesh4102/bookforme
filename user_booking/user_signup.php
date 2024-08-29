<!DOCTYPE html>
<html>

<head>
	<title>New User SignUp</title>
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
			height: 140vh;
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
			<div class="nav pt-2 px-5">
				<b>
					<p href="#" class="navbar-brand h1">Book For Me</p>
				</b>
			</div>


			<ul class="nav mx-5">
				<li class="nav-item p-1"><a class="active nav-link" href="../index.php">HOME</a>
				<li class="nav-item p-1"><a class="nav-link" href="admin_login.php">HOTEL LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="user_login.php">USER LOGIN</a></li>
				<li class="nav-item p-1"><a href="" class="nav-link">ADMIN LOGIN</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
				<li class="nav-item p-1"><a class="nav-link" href="image_gallery.php">IMAGE GALLERY</a>
				<li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
			</ul>
		</nav>
		<div class="container mt-2 p-3">
			<div class="row">
				<div class="col-lg-6 d-block mx-auto p-5">
					<form action="user_signed_up.php" method="post">
						<table class="table">
							<tr>
								<td colspan="2">
									<p class="display-4 text-center"><b>SignUp</b></p>
								</td>
							</tr>
							<tr>
								<td>Name: </td>
								<td><input class="form-control" type="text" name="name" placeholder="Enter Name" required></td>
							</tr>
							<tr>
								<td>Phone Number: </td>
								<td><input class="form-control" type="number" name="phone" placeholder="Enter Number" required></td>
							</tr>
							<tr>
								<td>Password: </td>
								<td><input class="form-control" type="password" name="password" placeholder="Enter Password" required></td>
							</tr>
							<tr>
								<td>Email ID: </td>
								<td><input class="form-control" type="email" name="email" placeholder="Enter Email" required></td>
							</tr>
							<tr>
								<td>ID Proof: </td>
								<td><input class="form-control" type="text" name="idproof" placeholder="Enter ID Proof" required></td>
							</tr>
							<tr>
								<td>Date of birth: </td>
								<td><input class="form-control" type="date" name="dob" value="01-01-2000" required></td>
							</tr>
							<tr>
								<td>Address:</td>
								<td><textarea name="address" id="address" class="form-control" placeholder="Enter Address" required></textarea></td>
							</tr>
							<tr>
								<td>City</td>
								<td><input type="text" name="city" class="form-control" placeholder="Enter City" required></td>
							</tr>
							<tr>
								<td>State</td>
								<td><input type="text" name="state" class="form-control" placeholder="Enter state" required></td>
							</tr>
							<tr>
								<td>Country</td>
								<td><input type="text" name="country" class="form-control" placeholder="Enter Country" required></td>
							</tr>
							<tr>
								<td colspan="2"><button class="btn btn-success d-block mx-auto px-5" type="submit">Submit</button></td>
							</tr>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
</body>

</html>