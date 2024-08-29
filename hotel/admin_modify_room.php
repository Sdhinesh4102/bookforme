<html>
	<?php
	include('./config.php');
	session_start();
	$bid = $_POST["book_id"];
	$checkout = $_POST["checkout"];
	$sql = "SELECT * FROM user_room_book WHERE hotelid='".$_SESSION['id']."' AND book_id='$bid'";
	$result=mysqli_query($conn,$sql);
	while($row = mysqli_fetch_array($result)){
	$checkin = $row['checkin'];
	$in = strtotime($checkin);
	$out = strtotime($checkout);
	$diff = abs($out - $in); 
	$years = floor($diff / (365*60*60*24));  
	$months = floor(($diff - $years * 365*60*60*24)/(30*60*60*24));
	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
	$price = 0;
	if(strcmp($row['room_type'], "Single bed")==0)
	{
		$price = 1000;
	}
	else if(strcmp($row['room_type'], "Double bed")==0)
	{
		$price = 1800;
	}
	else if(strcmp($row['room_type'], "Four bed")==0)
	{
		$price = 3000;
	}
	$row['price'] = $row['price'] - $price*$row['days'] + $price*$days;
	$sql = "UPDATE user_room_book SET checkout='$checkout', days='$days', price='".$row['price']."' WHERE book_id='$bid'";
	mysqli_query($conn,$sql);
	header("Location: admin_modify_room1.php");
}
	?>
</html>