<?php
include('../database.php');
session_start();
$msg = null;

if (isset($_POST['sendrequest'])) {
    $machanic = $_POST['machanicid'];
    $userid = $_SESSION["user_id"];
    $currentdatetime = date('Y-m-d H:i:s');
    $query = "INSERT INTO jobs (user_id, job_machanic, job_date, job_status) VALUES ('$userid', '$machanic', '$currentdatetime', 'Pending')";
    
    $results = mysqli_query($connection, $query);
    
    if ($results) {
        $msg = "Your request for a mechanic has been submitted successfully!";
    } else {
        die("Query failed: " . mysqli_error($connection));
    }
}

if (isset($msg)) {
    echo "<script>alert('$msg');</script>";
}

include('userheader.php');
?>

<style>
    body {
       background-color: #f0f8ff; 
        font-family: Arial, sans-serif;
    }
    .container {
        margin-top: 30px;
    }
    .card {
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        padding: 20px;
        background: white;
    }
    .btn-custom {
        background-color: #FF0000;
        color: white;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-custom:hover {
        background-color: #e0a800;
    }
</style>

<div class="container">
    <div class="card">
        <h2 class="text-center">Find a Mechanic in Your Area</h2>
        <form method="post">
            <div class="form-group">
                <label>Select City:</label>
                <select id="distt" name="district" class="form-control" onchange="loadarea()">
                    <option selected disabled>Select City</option>
                    <?php
                    $query = "SELECT * FROM cities";
                    $results = mysqli_query($connection, $query);
                    if ($results) {
                        while ($row = mysqli_fetch_object($results)) {
                            echo "<option value='{$row->city_id}'>{$row->city_name}</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Select Area:</label>
                <select id="area" name="area" class="form-control">
                    <option selected disabled>Select Area</option>
                </select>
            </div>
            <button type="submit" name="searchmechanic" class="btn btn-custom btn-block">Search</button>
        </form>
    </div>
</div>

<?php if (isset($_POST['searchmechanic'])) { ?>
    <div class="container mt-4">
        <div class="card">
            <h2 class="text-center">Available Mechanics</h2>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Experience</th>
                        <th>Rate/Hour</th>
                        <th>Contact</th>
                        <th>Service Type</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sno = 1;
                    $selectedarea = $_POST['area'];
                    $query = "SELECT *, IFNULL((SELECT SUM(rating)/COUNT(rating) FROM feedback WHERE feedback_proffessional = professional.mechanic_id), 0) AS mechRating 
                              FROM professional 
                              INNER JOIN city_area ON city_area.area_id = professional.machanic_city_area 
                              INNER JOIN cities ON cities.city_id = professional.mechanic_city 
                              WHERE machanic_city_area = '$selectedarea'";
                    $results = mysqli_query($connection, $query);
                    if ($results && mysqli_num_rows($results) > 0) {
                        while ($row = mysqli_fetch_object($results)) {
                            echo "<tr>
                                    <td>{$sno}</td>
                                    <td>{$row->mechanic_Fullname}</td>
                                    <td>{$row->mechanic_address}, {$row->area_name}, {$row->city_name}</td>
                                    <td>{$row->experience} Years</td>
                                    <td>{$row->rate_per_hour} Rupees</td>
                                    <td>{$row->mechanic_contact}</td>
                                    <td>" . (!empty($row->mechanic_type) ? $row->mechanic_type : '<span class=\'text-muted\'>N/A</span>') . "</td>
                                    <td>{$row->mechRating} Stars</td>
                                    <td>
                                        <form action='viewfeedback.php' method='POST' class='d-inline'>
                                            <input type='hidden' name='machanicid' value='{$row->mechanic_id}' />
                                            <button type='submit' name='viewfeedback' class='btn btn-info btn-sm'>Feedbacks</button>
                                        </form>
                                        <form action='' method='POST' class='d-inline'>
                                            <input type='hidden' name='machanicid' value='{$row->mechanic_id}' />
                                            <button type='submit' name='sendrequest' class='btn btn-success btn-sm'>Send Request</button>
                                        </form>
                                    </td>
                                  </tr>";
                            $sno++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>

<script>
function loadarea() {
    var district = document.getElementById("distt").value;
    fetch("selectarea_ajax.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "distt=" + district
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("area").innerHTML = data;
    });
}
</script>

<?php include('footer.php'); ?>