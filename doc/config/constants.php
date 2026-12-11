<?php	

	session_start();

	define('SITEURL','http://localhost/food-order/');
	define('LOCALHOST','localhost');
	define('DB_USERNAME','root');
	define('DB_PASSWORD','');
	define('DB_NAME','food-order');

	$conn=mysqli_connect(LOCALHOST,DB_USERNAME,DB_PASSWORD) or die(mysqli_error());
	$db_select=mysqli_select_db($conn,DB_NAME) or die(mysqli_error());

	//Run a query with prepared statement so user input is never put into the SQL text
	//$types: one letter per parameter, i=integer d=decimal s=string
	//returns a result for SELECT, true for INSERT/UPDATE/DELETE, false on error
	function db_query($conn,$sql,$types='',$params=array())
	{
		$stmt=mysqli_prepare($conn,$sql);
		if($stmt===false)
		{
			return false;
		}
		if($types!='')
		{
			mysqli_stmt_bind_param($stmt,$types,...$params);
		}
		if(!mysqli_stmt_execute($stmt))
		{
			return false;
		}
		$result=mysqli_stmt_get_result($stmt);
		if($result===false)
		{
			return mysqli_stmt_errno($stmt)==0;
		}
		return $result;
	}

	//Make text safe to print inside HTML, so typed-in text can not add scripts to the page
	function e($text)
	{
		return htmlspecialchars((string)$text,ENT_QUOTES,'UTF-8');
	}

	//Check an admin's password
	//Old accounts were saved with md5: they still work once, and the password is saved again with password_hash
	function admin_password_ok($conn,$row,$password)
	{
		if(password_verify($password,$row['password']))
		{
			return true;
		}
		if(hash_equals($row['password'],md5($password)))
		{
			db_query($conn,"UPDATE tbl_admin SET password=? WHERE id=?",'si',array(password_hash($password,PASSWORD_DEFAULT),$row['id']));
			return true;
		}
		return false;
	}
?>