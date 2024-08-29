<?php
include('./config.php');
session_start();
if (strlen($_SESSION['id']==0)) {
    header('Location: logout.php');
} else {
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel | Update Profile</title>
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
                height: 150vh;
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
                        <p class="h3"><?php echo $_SESSION['name']; ?></p>
                    </b>
                </div>

                <ul class="nav mx-5">
                    <li class="nav-item"><a class="nav-link active" href="admin_view.php">Rooms Info</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_room_admin.php">Add Room</a></li>
                    <li class="nav-item"><a class="nav-link" href="remove_room_admin.php">Remove Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_room_status.php">Booking Requests</a></li>
                    <li class="nav-item"><a class="nav-link" href="confirmed_bookings.php">Confirmed Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking_history.php">Booking History</a></li>
                    <li class="nav-item"><a href="update_profile.php" class="nav-link">Update Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </nav>
            <div class="container mt-5 p-3">
                <div class="row">
                    <div class="col-lg-6 mt-5 p-3 d-block mx-auto">
                        <p class="display-5 text-center">Update Profile</p>
                        <?php
                        $sql = "SELECT * FROM hotel where id='".$_SESSION['id']."'";
                        $result = mysqli_query($conn, $sql);
                        ?>
                        <form action="" method="post">
                            <?php while($row = mysqli_fetch_array($result)){ ?>
                            <table class="table">
                                <tr>
                                    <td><p class="form-label">Hotel Name</p></td>
                                    <td><input type="text" class="form-control" name="hotelname" placeholder="<?php echo $row['hotelname']; ?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Owner Name</p></td>
                                    <td><input type="text" class="form-control" name="ownername" placeholder="<?php echo $row['ownername']; ?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Phone Number</p></td>
                                    <td><input type="text" class="form-control" name="phone" placeholder="<?php echo $row['phone']; ?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Email</p></td>
                                    <td><input type="email" class="form-control" name="email" placeholder="<?php echo $row['email'];?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Password</p></td>
                                    <td><input type="password" class="form-control" name="password" placeholder="Enter the new Password" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Confirm Password</p></td>
                                    <td><input type="password" class="form-control" name="cpassword" placeholder="Enter the Confirm Password" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Address</p></td>
                                    <td><textarea name="address" id="" class="form-control" placeholder="<?php echo $row['address']; ?>" required></textarea></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">City</p></td>
                                    <td><input type="text" class="form-control" name="city" placeholder="<?php echo $row['city']; ?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">State</p></td>
                                    <td><input type="text" class="form-control" name="state" placeholder="<?php echo $row['state']; ?>" required></td>
                                </tr>
                                <tr>
                                    <td><p class="form-label">Country</p></td>
                                    <td><input type="text" class="form-control" name="country" placeholder="<?php echo $row['country']; ?>"></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><button class="btn btn-success mx-auto d-block mt-4" type="submit" name="submit">Update</button></td>
                                </tr>
                            </table>
                            <?php }?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
if(isset($_POST['submit'])){
    $hotelname = $_POST['hotelname'];
    $ownername = $_POST['ownername'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    if($password == $cpassword){
        $sql1 = "UPDATE hotel set hotelname = '$hotelname', ownername = '$ownername', phone = '$phone', email = '$email', password = '$password', address = '$address', city = '$city', state = '$state', country = '$country' WHERE id ='".$_SESSION['id']."'";
        mysqli_query($conn,$sql1);
        echo '<script> alert("Hotel Profile is Updated"); </script>';
    }
    else{
        echo '<script> alert("Password and Confirm Password does not match"); </script>';
    }
}
}
?>
