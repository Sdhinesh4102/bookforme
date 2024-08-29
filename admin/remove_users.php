<?php
include('./config.php');
session_start();
if (strlen($_SESSION['id'] == 0) && strlen($_SESSION['name'] == 0)) {
    header('location: logout.php');
} else {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin | Remove Users</title>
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
                        <p class="display-5 text-center">Remove Users</p>
                        <form action="" method="post">
                            <input type="email" class="form-control" name="email" placeholder="Enter Hotel Email" required>
                            <button class="btn btn-success mt-3 d-block mx-auto" name="search">Search</button>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 mt-5 p-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>
                                        <p>User Name</p>
                                    </th>
                                    <th>
                                        <p>Date of Birth</p>
                                    </th>
                                    <th>
                                        <p>Phone Number</p>
                                    </th>
                                    <th>
                                        <p>Email</p>
                                    </th>
                                    <th>
                                        <p>ID Proof</p>
                                    </th>
                                    <th>
                                        <p>Address</p>
                                    </th>
                                    <th>
                                        <p>City</p>
                                    </th>
                                    <th>
                                        <p>State</p>
                                    </th>
                                    <th>
                                        <p>Action</p>
                                    </th>
                                </tr>
                            </thead>
                            <form action="" method="post">
                                <?php
                                if (isset($_POST['search'])) {
                                    $email = $_POST['email'];
                                    $sql1 = "SELECT * FROM user_login where email = '$email' ";
                                    $result1 = mysqli_query($conn, $sql1);
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                ?>
                                        <tr>
                                            <td><?php echo $row1['name']; ?></td>
                                            <td><?php echo $row1['dob']; ?></td>
                                            <td><?php echo $row1['phone']; ?></td>
                                            <td><?php echo $row1['email']; ?></td>
                                            <td><?php echo $row1['idproof'];?></td>
                                            <td><?php echo $row1['address']; ?></td>
                                            <td><?php echo $row1['city']; ?></td>
                                            <td><?php echo $row1['state']; ?></td>
                                            <td><button href="" class="btn btn-danger" type="submit" name="delete">Delete</button></td>
                                    <?php
                                    }
                                } ?>
                                        </tr>
                            </form>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </body>

    </html>

<?php
    if (isset($_POST['delete'])) {
        $uid = $_GET['id'];
        $sql2 = "DELETE * FROM user_login where id = '$uid' ";
        $result2 = mysqli_query($conn, $sql2);
        if ($result2) {
            echo '<script> alert("User Deleted"); </script>';
        } else {
            echo '<script> alert("User Not Deleted"); </script>';
        }
    }
}
?>