<html>
<?php
	include('./config.php');
	session_start();
	$num = $_POST["noofrooms"];
	$r = $_POST["rooms"];
	$sql = "UPDATE rooms_count SET available_rooms = available_rooms-$num WHERE room_type='$r' and hotelid='".$_SESSION['id']."'";
	if(mysqli_query($conn,$sql))
	{
		header("Location: admin_room_removed1.php");
	}
?>
</html>