
<?php
		include('./config.php');
		
		$k = 0;
		if ($result=mysqli_query($conn,$sql))
		{
			while ($row=mysqli_fetch_array($result))
		   	{
		   		if($email==$row['email'] && $dob==$row['dob'])
		   		{
					header("Location: user_found.php");
					$k = 1;
		   		}
		   	}
			mysqli_free_result($result);
		}
		if($k==0)
		{
			header("Location: user_not_found.php");
		}
	?>