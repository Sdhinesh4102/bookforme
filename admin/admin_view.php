<?php
include('./config.php');
session_start();
if(strlen($_SESSION['id']==0) && strlen($_SESSION['name']==0)){
    header('location: logout.php');
}
else{
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin|User Info</title>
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
            <div class="row mt-5">
                <div class="col-lg-6 d-block mx-auto p-3">
                    <p class="display-5 text-center">Search Hotel</p>
                    <form action="" method="post">
                        <input type="text" class="form-control" name="search" placeholder="Enter the Hotel Email" required>
                        <button class="btn btn-success mt-4 d-block mx-auto" type="submit" name="submit">Search</button>
                    </form>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12 mt-5 p-3">
                    <table class="table">
                        <tr>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                            <th>Owner Name</th>
                            <th>Address</th>
                        </tr>
                        <?php
                        if (isset($_POST['submit'])) {
                            $search = $_POST['search'];
                            $sql1 = "SELECT * FROM hotel where email = '$search'";
                            $result1 = mysqli_query($conn, $sql1);
                            while ($row1 = mysqli_fetch_array($result1)) {
                        ?>
                                <tr>
                                    <td><?php echo $row1['hotelname']; ?></td>
                                    <td><?php echo $row1['phone']; ?></td>
                                    <td><?php echo $row1['email']; ?></td>
                                    <td><?php echo $row1['ownername']; ?></td>
                                    <td><?php echo $row1['address'].",".$row1['city'].",".$row1['state'].",".$row1['country'];
                                    }
                                } ?></td>
                                </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php }?>