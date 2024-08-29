<html>
<body>
	<?php
		include('./config.php');
		session_start();
		$bid = $_POST["book_id"];
		$sql = "SELECT * from user_room_book WHERE hotelid='".$_SESSION['id']."'";
		$result=mysqli_query($conn,$sql);
		while ($row=mysqli_fetch_array($result))
	   	{
			if($bid==$row['book_id'])
			{
				$room = $row['room_type'];
				$sql1 = "SELECT * FROM rooms_count WHERE room_type='$room' and hotelid='".$_SESSION['id']."'";
				$result1 = mysqli_query($conn,$sql1);
				$r = mysqli_fetch_array($result1);
				if($r['available_rooms']>0)
				{
					$r['available_rooms'] = $r['available_rooms'] - 1;
					$sql2 = "UPDATE rooms_count SET available_rooms='".$r['available_rooms']."' WHERE room_type='$room' and hotelid='".$_SESSION['id']."'";
					mysqli_query($conn, $sql2);
					$r['occupied_rooms'] = $r['occupied_rooms'] + 1;
					$sql2 = "UPDATE rooms_count SET occupied_rooms='".$r['occupied_rooms']."' WHERE room_type='$room' and hotelid='".$_SESSION['id']."'";
					mysqli_query($conn, $sql2);
					$sql2 = "UPDATE user_room_book SET status='Confirmed' WHERE book_id='$bid' and hotelid='".$_SESSION['id']."'";
					mysqli_query($conn, $sql2);
					$sql2 = "INSERT INTO confirmed_booking(phone, name, idproof, room_type, checkin, checkout, days, ac, breakfast, lunch, snacks, dinner, swimming, price, book_id, hotelid, userid) VALUES ('".$row['phone']."','".$row['name']."','".$row['idproof']."','".$row['room_type']."','".$row['checkin']."','".$row['checkout']."','".$row['days']."','".$row['ac']."','".$row['breakfast']."','".$row['lunch']."','".$row['snacks']."','".$row['dinner']."','".$row['swimming']."','".$row['price']."','".$row['price']."'".$row['book_id']."','".$row['hotelid']."','".$row['userid']."')";
					mysqli_query($conn, $sql2);
					header("Location: confirm_room1.php");
				}
				else
				{
					header("Location: confirm_room2.php");
				}
			}
		}
	?>
</body>
</html>