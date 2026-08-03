<?php
include('./database.php');
include('./navbar.php');
$msg = null;
session_start();

if (isset($_POST['sendrequest'])) {
    $msg = "You are not logged in! Please login first to send a request.";
}

if (isset($_POST['viewfeedback'])) {
    $msg = "You are not logged in! Please login first to view feedback.";
}

if (isset($msg)) {
    echo ("<script>alert('" . $msg . "'); window.location.replace('login.php');</script>");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Mechanic - GoMechanic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #2a9d8f, #264653); /* Gradient background */
            color: white; /* Text color */
            font-family: Arial, sans-serif;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .headernav a {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            color: #007bff;
            text-decoration: none;
            padding: 10px;
            transition: 0.3s;
        }

        .headernav a:hover {
            color: #0056b3;
        }

        .btn-custom {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #218838;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .form-control {
            border-radius: 5px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            padding: 10px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            font-size: 16px;
        }

        /* Add gradient background to the section boxes */
        .section-box {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .section-table-header {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- "Find a Mechanic in Your Area" Section Box -->
        <div class="section-box">
            <h2 class="text-center">Find a Mechanic in Your Area</h2>

            <form method="post" action="" class="mt-4">
                <div class="form-group">
                    <label for="distt"><strong>Select City:</strong></label>
                    <select id="distt" name="disstrict" class="form-control" onchange="loadarea()">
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
                    <label for="area"><strong>Select Area:</strong></label>
                    <select id="area" name="area" class="form-control">
                        <option selected disabled>Select Area</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mechtype"><strong>Mechanic Type (Optional):</strong></label>
                    <select id="mechtype" name="mechanic_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Engine">🔧 Engine</option>
                        <option value="Electrical">⚡ Electrical</option>
                        <option value="Car Washing">🚿 Car Washing</option>
                        <option value="Tyre &amp; Wheel">🔩 Tyre &amp; Wheel</option>
                        <option value="AC Repair">❄️ AC Repair</option>
                    </select>
                </div>

                <input type="submit" value="Search" name="searchmechanic" class="btn btn-custom btn-block">
            </form>
        </div>

        <!-- "All Mechanics in Your Selected Area" Section Box -->
        <?php
        if (isset($_POST['searchmechanic']) && isset($_POST['area'])) {
            echo '<div class="section-box">';
            echo '<h3 class="text-center">All Mechanics in Your Selected Area</h3>';
            echo '<table class="table table-bordered mt-3">
                    <tr class="section-table-header">
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Address</th>
                        <th>Experience</th>
                        <th>Rate/Hour</th>
                        <th>Contact</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Request</th>
                    </tr>';
            
            $sno = 1;
            $selectedarea = $_POST['area'];
            $selectedtype = isset($_POST['mechanic_type']) ? mysqli_real_escape_string($connection, $_POST['mechanic_type']) : '';

            $type_icons = [
                'Engine'       => '🔧',
                'Electrical'   => '⚡',
                'Car Washing'  => '🚿',
                'Tyre & Wheel' => '🔩',
                'AC Repair'    => '❄️',
            ];

            $type_filter = $selectedtype ? "AND professional.mechanic_type = '$selectedtype'" : '';

            $query = "SELECT *, IFNULL((SELECT (SUM(rating) / COUNT(rating)) FROM feedback WHERE feedback_proffessional=professional.mechanic_id), 0) AS mechRating 
                      FROM professional 
                      INNER JOIN city_area ON city_area.area_id = professional.machanic_city_area 
                      INNER JOIN cities ON cities.city_id = professional.mechanic_city 
                      WHERE machanic_city_area = '$selectedarea' $type_filter";

            $results = mysqli_query($connection, $query);
            if ($results && mysqli_num_rows($results) > 0) {
                while ($row = mysqli_fetch_object($results)) {
                    $typeLabel = $row->mechanic_type ?: 'General';
                    $typeIcon  = $type_icons[$row->mechanic_type] ?? '🔧';
                    echo "<tr>
                            <td>{$sno}</td>
                            <td>{$row->mechanic_Fullname}</td>
                            <td><span style='background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:13px;font-weight:600;'>{$typeIcon} {$typeLabel}</span></td>
                            <td>{$row->mechanic_address}, {$row->area_name}, {$row->city_name}</td>
                            <td>{$row->experience} Years</td>
                            <td>{$row->rate_per_hour} Rupees</td>
                            <td>{$row->mechanic_contact}</td>
                            <td>{$row->mechRating} Stars</td>
                            <td>
                                <form method='POST'>
                                    <input type='hidden' name='machanicid' value='{$row->mechanic_id}'/>
                                    <input type='submit' name='viewfeedback' value='View Feedback' class='btn btn-info btn-sm'/>
                                </form>
                            </td>
                            <td>
                                <form method='POST'>
                                    <input type='hidden' name='machanicid' value='{$row->mechanic_id}'/>
                                    <input type='submit' name='sendrequest' value='Send Request' class='btn btn-success btn-sm'/>
                                </form>
                            </td>
                          </tr>";
                    $sno++;
                }
            } else {
                echo "<tr><td colspan='10' class='text-center text-danger'>No mechanics found in the selected area.</td></tr>";
            }
            echo "</table>";
            echo '</div>';
        }
        ?>
    </div>

    <div class="footer">
        © 2026 GoMechanic - All Rights Reserved.
    </div>

    <script>
        function loadarea() {
            var district = $('#distt').val();
            $.ajax({
                type: "POST",
                url: "selectarea_ajax.php",
                data: { 'distt': district },
                success: function(data) {
                    $('#area').html(data);
                }
            });
        }
    </script>

</body>

</html>