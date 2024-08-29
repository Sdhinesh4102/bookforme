<?php
include('./config.php');
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Hotel Found</title>
    <link rel="stylesheet" href="./scss/css/bootstrap.min.css">
    <script src="./scss/js/bootstrap.min.js"></script>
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
                    <p class="navbar-brand h1">Book For Me</p>
                </b>
            </div>

            <ul class="nav mx-5">
                <li class="nav-item p-1"><a class="active nav-link" href="index.php">HOME</a></li>
                <li class="nav-item p-1"><a class="nav-link" href="./hotel/admin_login.php">HOTEL LOGIN</a></li>
                <li class="nav-item p-1"><a class="nav-link" href="./user_booking/user_login.php">USER LOGIN</a></li>
                <li class="nav-item p-1"><a href="../admin/login.php" class="nav-link">ADMIN LOGIN</a></li>
                <li class="nav-item p-1"><a class="nav-link" href="#rooms_and_rates">ROOM GALLERY</a></li>
                <li class="nav-item p-1"><a class="nav-link" href="#contact">CONTACT DETAILS</a></li>
            </ul>
        </nav>
        <div class="container mt-5 p-3">
            <div class="row mt-5">
                <div class="col-lg-6 d-block mx-auto p-3 mt-5 text-center">
                    <?php
                    if (isset($_POST['submit'])) {
                        $email = $_POST["email"];
                        $name = $_POST["name"];
                        $sql = "SELECT * FROM hotel WHERE email = '$email' AND hotelname = '$name'";
                        $result = mysqli_query($conn, $sql);
                        if ($row = mysqli_fetch_array($result)) {
                            echo "Your password is: " . $row['password'];
                            ?>
                            <a href="admin_login.php" class="nav-link"><button class="btn btn-primary d-block mx-auto px-5">Redirect to Hotel Login</button></a>
                            <?php
                        } else {
                            header("Location: admin_not_found.php");
                        }
                        mysqli_free_result($result);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
