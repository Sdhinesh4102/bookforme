<html>
	<?php
	include('./config.php');
	session_start();
	$country = $_POST['country'];
	$state = $_POST['state'];
	$city = $_POST['city'];
	$hotelid = $_POST['hotel'];
	$room = $_POST["rooms"];
	$checkin = $_POST["checkin"];
	$checkout = $_POST["checkout"];
	$ac = isset($_POST["ac"]) ? "true":"false";
	$breakfast = isset($_POST["breakfast"]) ? "true":"false";
	$lunch = isset($_POST["lunch"]) ? "true":"false";
	$snacks = isset($_POST["snacks"]) ? "true":"false";
	$dinner = isset($_POST["dinner"]) ? "true":"false";
	$swimming = isset($_POST["swimming"]) ? "true":"false";
	$in = strtotime($checkin);
	$out = strtotime($checkout);
	$diff = abs($out - $in); 
	$years = floor($diff / (365*60*60*24));  
	$months = floor(($diff - $years * 365*60*60*24)/(30*60*60*24));
	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
	$sql = "SELECT * FROM user_login where id = '". $_SESSION['id']."'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	$phone = $row['phone'];
	$name = $_SESSION['name'];
	$idproof = $row['idproof'];
	$userid = $_SESSION['id'];
	$status = "Waiting";
	$price = 0;
	if(strcmp($room, "Single bed")==0)
	{
		$price = 1000;
	}
	else if(strcmp($room, "Double bed")==0)
	{
		$price = 1800;
	}
	else if(strcmp($room, "Four bed")==0)
	{
		$price = 3000;
	}
	$price = $price*$days;
	$additional = 0;
	if(strcmp($ac, "true")==0)
	{
		$additional = $additional + 300;
	}
	if(strcmp($breakfast, "true")==0)
	{
		$additional = $additional + 150;
	}
	if(strcmp($lunch, "true")==0)
	{
		$additional = $additional + 300;
	}
	if(strcmp($snacks, "true")==0)
	{
		$additional = $additional + 120;
	}
	if(strcmp($dinner, "true")==0)
	{
		$additional = $additional + 250;
	}
	if(strcmp($swimming, "true")==0)
	{
		$additional = $additional + 300;
	}
	$sqlt = "SELECT * from book_id";
	$result=mysqli_query($conn,$sqlt);
	$row=mysqli_fetch_array($result);
	$t = $row['book_id'];
	$price = $price + $days*$additional;
	$sql = "INSERT INTO user_room_book(userid, phone, name, idproof, room_type, checkin, checkout, days, ac, breakfast, lunch, snacks, dinner, swimming, status, price, hotelid, city, state, country, book_id) VALUES ('$userid', '$phone', '$name', '$idproof', '$room', '$checkin', '$checkout', '$days', '$ac', '$breakfast', '$lunch', '$snacks', '$dinner', '$swimming', '$status', '$price', '$hotelid', '$city', '$state', '$country', '$t')";
	mysqli_query($conn, $sql);
	$t = $t + 1;
	$sqlt = "DELETE from book_id";
	mysqli_query($conn,$sqlt);
	$sqlt = "INSERT INTO book_id VALUES ('$t')";
	mysqli_query($conn,$sqlt);
	header("Location: bookroom2.php");
	?>
</html>