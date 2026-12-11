<?php include('../config/constants.php');?>
<html>
	<head>
		<title>Login - Food Order System</title>
		<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>

		<div class= "login">
			<h1 class="text-center">Login</h1>
			<br><br>


			<?php
				if(isset($_SESSION['login']))
				{
					echo $_SESSION['login'];
					unset($_SESSION['login']);
				}
				
				if(isset($_SESSION['no-login-message']))
				{
					echo $_SESSION['no-login-message'];
					unset($_SESSION['no-login-message']);
				}
			?>

			<br><br>
			<!--login Form Starts Here-->
			<form action=""method="POST" class="text-center">
			Username:<br>
			<input type="text" name="username"placeholder="Enter Username"><br><br>

			Password:<br>
			<input type="password" name="password"placeholder="Enter Password"><br><br>

			<input type="submit" name="submit" value="Login" class="btn-primary">
			<br><br>
			</form>
			<!---Login Forms ends here-->

			<p class="text-center">Created by <a href"#">TKU</a></p>
	</body>
<html>

<?php

	//check whether the Submit button is clicked or not

	if(isset($_POST['submit']))
	{
		//Process for Login
		//Get the Data from Login form
		$username = $_POST['username'];
		$password = $_POST['password'];

		//SQL check whetehter  the user exists
		$sql="SELECT * FROM tbl_admin WHERE username=?";

		//execute the query
		$res =db_query($conn,$sql,'s',array($username));

		// count rows to check whether the user exist  or not
		$count=mysqli_num_rows($res);

		//the user exists and the password is right
		if($count==1 && admin_password_ok($conn,mysqli_fetch_assoc($res),$password))
		{
			//user available and login acecess
			$_SESSION['login']="<div class='success'> Login Sucessful</div>";
			$_SESSION['user']=$username;//to check whether the user is logged in or not and logout will unset it
			//Redirect to home page/dashboard
			header("location:".SITEURL.'admin/');
		}else
		{
			//user not available
			$_SESSION['login']="<div class='error text-center'> Username or Password did not match</div>";
			//Redirect to home page/dashboard
			header("location:".SITEURL.'admin/login.php');
		}
	}
?>