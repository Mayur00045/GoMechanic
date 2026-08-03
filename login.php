<?php
include('database.php');
$msg = null;
if (isset($_POST['login'])) {
	if (isset($_POST['username']) && isset($_POST['password'])) {
		if (!empty($_POST['username']) && !empty($_POST['password'])) {

			$username = $_POST['username'];
			$password = $_POST['password'];
			$usertype = $_POST['usertype'];

			if ($usertype == 'Admin') {
				$query = "SELECT * FROM admin WHERE admin_username = '$username' AND admin_password = '$password'";
				$results = mysqli_query($connection, $query);
				if ($results && mysqli_num_rows($results) > 0) {
					$row = mysqli_fetch_object($results);
					session_start();
					$_SESSION["user_id"] = $row->admin_id;
					$_SESSION["user_name"] = $row->admin_name;
					header('Location: admin/adminhome.php');
					exit();
				} else {
					$msg = "Incorrect Username Or Password";
				}
			} elseif ($usertype == 'machanic') {
				$query = "SELECT * FROM professional WHERE mechanic_email = '$username' AND password = '$password'";
				$results = mysqli_query($connection, $query);
				if ($results && mysqli_num_rows($results) > 0) {
					$row = mysqli_fetch_object($results);
					session_start();
					$_SESSION["proff_id"] = $row->mechanic_id;
					$_SESSION["proff_name"] = $row->mechanic_Fullname;
					$_SESSION["professionid"] = $row->profession;
					header('Location: machanic/professionalhome.php');
					exit();
				} else {
					$msg = "Incorrect Username Or Password";
				}
			} elseif ($usertype == 'User') {
				$query = "SELECT * FROM user WHERE user_email = '$username' AND user_password = '$password'";
				$results = mysqli_query($connection, $query);
				if ($results && mysqli_num_rows($results) > 0) {
					$row = mysqli_fetch_object($results);
					session_start();
					$_SESSION["user_id"] = $row->user_id;
					$_SESSION["user_name"] = $row->user_Fullname;
					header('Location: user/userhome.php');
					exit();
				} else {
					$msg = "Incorrect Username Or Password";
				}
			}
		} else {
			$msg = "Fill all input fields";
		}
	} else {
		$msg = "Please log in properly.";
	}
}
if (isset($msg)) {
	echo "<script>alert('$msg');</script>";
}
?>

<html>
<head>
	<title>GoMechanic - Login</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
	<script src="https://kit.fontawesome.com/f19af8a373.js" crossorigin="anonymous"></script>
	<style>
		body {
			background: linear-gradient(to right, #6a11cb, #2575fc);
			font-family: Arial, sans-serif;
			color: white;
		}
		.container {
			max-width: 400px;
			margin: 80px auto;
			background: white;
			padding: 30px;
			border-radius: 10px;
			box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
			color: black;
		}
		input[type="text"], input[type="password"], select {
			width: 100%;
			padding: 10px;
			margin: 10px 0;
			border: 1px solid #ccc;
			border-radius: 5px;
		}
		input[type="submit"] {
			width: 100%;
			padding: 10px;
			background: #34a1eb;
			color: white;
			border: none;
			border-radius: 5px;
			cursor: pointer;
			transition: 0.3s;
		}
		input[type="submit"]:hover {
			background: #007bff;
		}
		.text-center {
			text-align: center;
		}
	</style>
</head>
<body>
	<div class="container">
		<h2 class="text-center">Login</h2>
		<form method="post" action="">
			<input type="text" name="username" placeholder="Email">
			<input type="password" name="password" placeholder="Password">
			<select name="usertype">
				<option selected disabled>Select Type</option>
				<option value="Admin">Admin</option>
				<option value="machanic">Mechanic</option>
				<option value="User">User</option>
			</select>
			<input type="submit" value="Login" name="login">
			<p class="text-center"><a href="index.php">Don't Have an Account? Sign Up</a></p>
		</form>
	</div>
</body>
</html>
