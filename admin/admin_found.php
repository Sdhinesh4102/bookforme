<?php
include('./config.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | FOUND</title>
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
                <li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
            </ul>
        </nav>
        <div class="container mt-5 p-3">
            <div class="row mt-5">
                <div class="col-lg-6 d-block mx-auto mt-5 p-3">
                    <p class="text-center">
                        <?php
                        if (isset($_POST['submit'])) {
                            $email = $_POST['email'];
                            $name = $_POST['name'];
                            $k = 0;
                            $sql = "SELECT * FROM admin where email='$email' and name='$name'";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result)) {
                                if ($email == $row['email'] && $name == $row['name']) {
                                    echo "Your password is: " . $row['password'];
                                    $k = 1;
                                }
                            }
                            if ($k == 0) {
                                header('Location: admin_not_found.php');
                            }
                        }
                        ?>
                    </p>
                    <a href="login.php" class="nav-link"><button class="btn btn-primary mx-auto d-block px-5">Redirect to Admin Login</button></a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>