<html>
<body><?php
	include('./config.php');
	$phone = $_POST["phone"];
	$password = $_POST["password"];
	$name = $_POST["name"];
	$email = $_POST["email"];
	$idproof = $_POST["idproof"];
	$dob = $_POST["dob"];
	$address = $_POST['address'];
	$city = $_POST['city'];
	$state = $_POST['state'];
	$country = $_POST['country'];
	$sql = "INSERT INTO user_login(phone, password, name, email, idproof, dob, address, city, state, country) VALUES('$phone', '$password', '$name', '$email', '$idproof', '$dob', '$address', '$city', '$state', '$country')";
	if($conn->query($sql)==TRUE)
	{
		header("Location: user_created.php");
	}
	else
	{
		header("Location: user_not_created.php");
	}
?>
</body>
</html>