<html>
<body><?php
	include('./config.php');
	session_start();
	$phone = $_POST["phone"];
	$pwd = $_POST["password"];
	$sql = "SELECT * from user_login where phone = '$phone'";
	if ($result=mysqli_query($conn,$sql))
  	{
  		while ($row=mysqli_fetch_array($result))
    	{
    		if($phone == $row['phone'] && $pwd == $row['password'])
    		{
				$_SESSION['name'] = $row['name'];
				$_SESSION['id'] = $row['id'];
    			header("Location: user_view.php");
    			break;
    		}
    	}
  		mysqli_free_result($result);
	}
?>
</body>
</html>