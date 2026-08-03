<?php
require '../database.php';
$error = null;
$msg = null;

if (isset($_POST['add_city'])) {
    $city_name = $_POST['cityname'];
    $query = "SELECT * FROM cities WHERE city_name='$city_name'";
    $results = mysqli_query($connection, $query);
    
    if ($results) {
        if (mysqli_num_rows($results) > 0) {
            echo '<script>alert("City name already exists!");</script>';
        } else {
            $query = "INSERT INTO cities VALUES ('','$city_name')";
            $results = mysqli_query($connection, $query);
            if ($results) {
                echo '<script>alert("City added successfully!");</script>';
            }
        }
    }
}

require('adminheader.php');
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-body">
            <h2 class="text-center text-dark">Add New City</h2>
            <form method="post" action="">
                <div class="form-group">
                    <input type="text" name="cityname" class="form-control" placeholder="Enter City Name" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="add_city" class="btn btn-primary w-100">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

