<?php
require '../database.php';
$error = null;
$msg = null;
if (isset($_POST['add_area'])) {
    $city = $_POST['city'];
    $area_name = $_POST['area'];
    $query = "SELECT * FROM city_area WHERE area_name='$area_name' AND area_city='$city'";
    $results = mysqli_query($connection, $query);
    if ($results) {
        if (mysqli_num_rows($results) > 0) {
            echo('<script>alert("Area name already exists!");</script>');
        } else {
            $query = "INSERT INTO city_area VALUES ('', '$area_name', '$city')";
            $results = mysqli_query($connection, $query);
            if ($results) {
                echo('<script>alert("Area added successfully!");</script>');
            }
        }
    } else {
        echo mysqli_error($connection);
    }
}
require('adminheader.php');
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-dark text-white text-center">
                    <h3 class="my-2">Add New Area in City</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="">
                        <div class="form-group">
                            <label for="city">Select City</label>
                            <select name="city" id="city" class="form-control" required>
                                <option selected disabled>Select City</option>
                                <?php
                                $query = "SELECT * FROM cities";
                                $results = mysqli_query($connection, $query);
                                if ($results) {
                                    if (mysqli_num_rows($results) > 0) {
                                        while ($row = mysqli_fetch_object($results)) {
                                            $cityid = $row->city_id;
                                            $cityName = $row->city_name;
                                            echo "<option value='$cityid'>$cityName</option>";
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="area">Area Name</label>
                            <input type="text" name="area" id="area" class="form-control" placeholder="Enter Area Name" required>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="add_area" class="btn btn-primary w-100">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


