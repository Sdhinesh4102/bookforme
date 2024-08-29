<html>
<body>
	<?php
		include('./config.php');
		session_start();
		$bid = $_POST["book_id"];
		$sql = "SELECT * from user_room_book where userid='".$_SESSION['id']."'";
		$result=mysqli_query($conn,$sql);
		while ($row=mysqli_fetch_array($result))
	   	{
			if($bid==$row['book_id'])
			{	
				$sql1 = "SELECT * FROM balance where userid='".$_SESSION['id']."'";
				$result1 = mysqli_query($conn,$sql1);
				$r = mysqli_fetch_row($result1);
				$r[0] = $r[0] + $row['price'];
				$sql2 = "DELETE FROM balance";
				mysqli_query($conn, $sql2);
				$sql2 = "INSERT INTO balance VALUES ('$r[0]')";
				mysqli_query($conn, $sql2);
				$sql2 = "INSERT INTO booked_hist VALUES ('$row[0]','$row[1]','$row[2]','$row[3]','$row[4]','$row[5]','$row[6]','$row[7]','$row[8]','$row[9]','$row[10]','$row[11]','$row[12]','$row[13]','$row[14]')";
				mysqli_query($conn, $sql2);
				$sql2 = "DELETE FROM confirmed_booking WHERE book_id='$bid'";
				mysqli_query($conn, $sql2);
				$sql2 = "UPDATE rooms_count SET available_rooms = available_rooms+1, occupied_rooms = occupied_rooms-1 WHERE room_type='$row[3]'";
				mysqli_query($conn, $sql2);
				header("Location: payment1.php");
			}
		}
	?>
</body>
</html>