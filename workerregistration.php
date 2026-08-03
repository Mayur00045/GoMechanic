<?php
include('database.php');

$msg = null;

if (isset($_POST['register'])) {

    // Check required fields
    if (
        !empty($_POST['name']) &&
        !empty($_POST['cnic']) &&
        !empty($_POST['mobile']) &&
        !empty($_POST['city']) &&
        !empty($_POST['mechanic_type']) &&
        !empty($_POST['password']) &&
        !empty($_POST['confirmpassword'])
    ) {

        $name = mysqli_real_escape_string($connection, $_POST['name']);
        $cnic = mysqli_real_escape_string($connection, $_POST['cnic']);
        $address = mysqli_real_escape_string($connection, $_POST['address']);
        $contact = mysqli_real_escape_string($connection, $_POST['mobile']);
        $city = mysqli_real_escape_string($connection, $_POST['city']);
        $area = mysqli_real_escape_string($connection, $_POST['area']);
        $email = mysqli_real_escape_string($connection, $_POST['email']);
        $experience = mysqli_real_escape_string($connection, $_POST['experience']);
        $hourlyrate = mysqli_real_escape_string($connection, $_POST['rate']);
        $mechanic_type = mysqli_real_escape_string($connection, $_POST['mechanic_type']);
        $password = mysqli_real_escape_string($connection, $_POST['password']);
        $confirm_password = mysqli_real_escape_string($connection, $_POST['confirmpassword']);

        // Password length check
        if (strlen($password) < 8) {

            $msg = "Your Password Must Contain At Least 8 Characters!";

        } else {

            // Password match check
            if ($password === $confirm_password) {

                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert mechanic
                $query = "INSERT INTO professional
                (
                    mechanic_Fullname,
                    mechanic_cnic,
                    mechanic_address,
                    mechanic_city,
                    machanic_city_area,
                    mechanic_contact,
                    mechanic_email,
                    experience,
                    rate_per_hour,
                    password,
                    status,
                    mechanic_type
                )
                VALUES
                (
                    '$name',
                    '$cnic',
                    '$address',
                    '$city',
                    '$area',
                    '$contact',
                    '$email',
                    '$experience',
                    '$hourlyrate',
                    '$hashed_password',
                    'Active',
                    '$mechanic_type'
                )";

                $results = mysqli_query($connection, $query);

                if ($results) {

                    $msg = "Mechanic registered successfully!";

                } else {

                    $msg = "Error in registration: " . mysqli_error($connection);
                }

            } else {

                $msg = "Passwords do not match!";
            }
        }

    } else {

        $msg = "Fill all input fields";
    }
}

// Display message
if (!empty($msg)) {
    echo "<script>alert('$msg');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
          integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
          crossorigin="anonymous">

    <script src="https://kit.fontawesome.com/f19af8a373.js"
            crossorigin="anonymous"></script>

    <title>Online Auto Mechanic Finder</title>

    <script type="text/javascript" src="./jquery.js"></script>

    <link rel="stylesheet" href="style.css">

    <script>

        function loadarea() {

            var district = $('#distt').val();

            $.ajax({
                type: "POST",
                url: "selectarea_ajax.php",
                data: { 'distt': district },

                success: function (data) {

                    console.log(data);

                    $('#area').append(data);
                }
            });
        }

    </script>

</head>

<body style="background: linear-gradient(to right, #2a9d8f, #264653); height: 100vh; color: #fff;">

<?php include('navbar.php'); ?>

<?php include('mechForm.php'); ?>

<?php include('footer.php'); ?>

</body>

</html>