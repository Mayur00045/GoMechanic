<?php
include('database.php');
$msg = null;
if (isset($_POST['register'])) {
	if (!empty($_POST['name']) && !empty($_POST['cnic']) && !empty($_POST['mobile']) && !empty($_POST['city']) && !empty($_POST['password']) && !empty($_POST['confirmpassword'])) {
		$name = $_POST['name'];
		$cnic = $_POST['cnic'];
		$adress = $_POST['address'];
		$contact = $_POST['mobile'];
		$city = $_POST['city'];
		$email = $_POST['email'];
		$password = $_POST['password'];
		$confirm_password = $_POST['confirmpassword'];



	{
			if ($password === $confirm_password) {
				$query = "INSERT INTO  user (user_Fullname,user_cnic,user_address,user_city,user_contact,user_email,user_password)
			VALUES ('$name','$cnic','$adress ','$city','$contact','$email','$password')";
				$results = mysqli_query($connection, $query);
				if ($results) {
					$msg = "User Registration Successfull";
				}
			}
		}

	} else {
		$msg = "Fill all input fields";
	}
}
if (isset($msg)) {
	echo ("<script>alert('" . $msg . "');</script>");
}
?>


<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
		integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<script src="https://kit.fontawesome.com/f19af8a373.js" crossorigin="anonymous">
	</script>
	<title>Online Auto Mechanic Finder</title>
	<link rel="stylesheet" href="style.css">
</head>

<body style="background: linear-gradient(to right, #2a9d8f, #264653); height: 100vh; color: #fff;">
	<?php include('navbar.php'); ?>


	<?php
    include('regForm.php');
    ?>



	<?php
    include('footer.php');
    ?>