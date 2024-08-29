	<?php
	include('./config.php');
	session_start();
	$bid = $_POST["book_id"];
	$sql = "SELECT * from user_room_book where userid='".$_SESSION['id']."'";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)) {
		if ($bid == $row['book_id']) {
			$sql1 = "DELETE FROM user_room_book WHERE book_id='$bid'";
			mysqli_query($conn, $sql1);
			header("Location: user_cancel_room1.php");
			break;
		}

		else{
			echo('<script> alert("Not found"); </script>');
			break;
		}
	}
	?>