<?php
include('./config.php');
session_start();
if(isset($_POST['submit'])){
	$email = $_POST["email"];
$name = $_POST["name"];
$sql = "SELECT * from hotel where email = '$email'";
$k = 0;
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
while ($row == TRUE) {
	if ($email == $row['email'] && $name == $row['hotelname']) {
		$_SESSION['name'] = $row['hotelname'];
		$_SESSION['id'] = $row['id'];
		header("Location: admin_found.php");
		break;
	}
}
mysqli_free_result($result);
if ($k == 0) {
	header("Location: admin_not_found.php");
}
}

?>
