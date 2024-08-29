<?php
include('./config.php');
session_start();
if(strlen($_SESSION['id']==0) && strlen($_SESSION['name']==0)){
    header('location: logout.php');
}
else{
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Update Admin</title>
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
            height: 120vh;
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

        .col-lg-12 {
            background-color: rgba(238, 240, 242, 0.9);
            border-radius: 15px;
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
            <div class="nav pt-1 mx-5">
                <b>
                    <p class="h3">Book For Me</p>
                </b>
            </div>

            <ul class="nav mx-5">
                <li class="nav-item"><a href="admin_view.php" class="nav-link">Hotel Info</a></li>
                <li class="nav-item"><a href="users.php" class="nav-link">Users Info</a></li>
                <li class="nav-item"><a href="add_hotel.php" class="nav-link">Add Hotels</a></li>
                <li class="nav-item"><a href="remove_hotel.php" class="nav-link">Remove Hotels</a></li>
                <li class="nav-item"><a href="remove_users.php" class="nav-link">Remove User</a></li>
                <li class="nav-item"><a href="update_profile.php" class="nav-link">Update Profile</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </nav>
        <div class="container mt-5 p-3">
            <div class="row">
                <div class="col-lg-6 d-block mx-auto p-3">
                    <p class="display-5 text-center">Update Profile</p>
                    <form action="" method="post">
                        <table class="table">
                            <tr>
                                <td>
                                    <p class="form-label">Name</p>
                                </td>
                                <td><input type="text" class="form-control" name="name" placeholder="Enter Name" required></td>
                            </tr>

                            <tr>
                                <td><p class="form-label">Email</p></td>
                                <td><input type="email" class="form-control" name="email" placeholder="Enter Email" required></td>
                            </tr>
                            <tr>
                                <td><p class="form-label">Password</p></td>
                                <td><input type="password" class="form-control" name="password" placeholder="Enter Password" required></td>
                            </tr>
                            <tr>
                                <td><p class="form-label">Confirm Password</p></td>
                                <td><input type="password" class="form-control" name="cpassword" placeholder="Enter Confirm Password" required></td>
                            </tr>
                        </table>
                        <button class="btn btn-success mx-auto d-block" type="submit" name="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php
	if (isset($_POST['submit'])) {
		$name = $_POST['name'];
		$email = $_POST['email'];
		$password = $_POST['password'];
		$cpassword = $_POST['cpassword'];

		if ($password == $cpassword) {
			$query = "UPDATE admin SET name = '$name', email = '$email', password = '$password' where id = '". $_SESSION['id']. "'";
			$sql = mysqli_query($conn, $query);
			if ($sql == TRUE) {
				echo '<script> alert("Admin is Updated"); </script>';
			} else {
				echo '<script> alert("Admin is not updated"); </script>';
			}
		} else {
			echo '<script> alert("Password not match"); </script>';
		}
	}
}
?>