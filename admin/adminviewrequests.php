<?php
include('adminheader.php');
require '../database.php';
session_start();

// Handle status updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $jobid = $_POST['jobid'];
    $new_job_status = $_POST['job_status'];
    $new_work_status = $_POST['work_status'];
    $new_payment_status = $_POST['payment_status']; // Get the payment status

    // Update the job status, work status, and payment status in the database
    $query = "UPDATE jobs SET job_status = '$new_job_status', work_status = '$new_work_status', payment_status = '$new_payment_status' WHERE job_id = '$jobid'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "<script>alert('Status updated successfully!'); window.location.href = 'adminviewrequests.php';</script>";
    } else {
        echo "<script>alert('Error updating status: " . mysqli_error($connection) . "');</script>";
    }
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_job'])) {
    $jobid = $_POST['jobid'];
    $query = "DELETE FROM jobs WHERE job_id = '$jobid'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "<script>alert('Job request deleted successfully!'); window.location.href = 'adminviewrequests.php';</script>";
    } else {
        echo "<script>alert('Error deleting job request: " . mysqli_error($connection) . "');</script>";
    }
}
?>

<style>
    .registrationbox {
        background: #f4f4f4;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
    .comboprofessionaldata h2 {
        text-align: center;
        color: #333;
    }
    .job-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
    }
    .job-table th, .job-table td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
    }
    .job-table th {
        background: #007BFF;
        color: white;
    }
    .update-button, .delete-button {
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        color: white;
        font-weight: bold;
    }
    .update-button {
        background: #28a745;
    }
    .delete-button {
        background: #dc3545;
    }
    .status-dropdown {
        padding: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
</style>

<div class="registrationbox">
    <div class="comboprofessionaldata">
        <h2>View & Manage All Requests</h2>
        <div class="bidsinformation">
            <table class="job-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>User Name</th>
                        <th>Mechanic Name</th>
                        <th>Mechanic Address</th>
                        <th>Request Date</th>
                        <th>Request Status</th>
                        <th>Work Status</th>
                        <th>Fixed Issue</th>
                        <th>Bill Amount</th>
                        <th>Payment Status</th> <!-- New Column -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch job requests along with mechanics & users and bill amount
                    $query = "SELECT jobs.job_id, jobs.job_status, jobs.work_status, jobs.job_date, jobs.bill_amount, jobs.fixed_issue, jobs.payment_status,
                                     user.user_Fullname, 
                                     professional.mechanic_Fullname, professional.mechanic_address, professional.mechanic_id,
                                     cities.city_name, city_area.area_name
                              FROM jobs 
                              INNER JOIN user ON user.user_id = jobs.user_id 
                              INNER JOIN professional ON professional.mechanic_id = jobs.job_machanic
                              INNER JOIN city_area ON city_area.area_id = professional.machanic_city_area
                              INNER JOIN cities ON cities.city_id = professional.mechanic_city";
                    
                    $results = mysqli_query($connection, $query);
                    $sno = 1;

                    if ($results && mysqli_num_rows($results) > 0) {
                        while ($row = mysqli_fetch_assoc($results)) {
                            $jobid = $row['job_id'];
                            $user_Name = htmlspecialchars($row['user_Fullname']);
                            $mach_Name = htmlspecialchars($row['mechanic_Fullname']);
                            $address = htmlspecialchars($row['mechanic_address']);
                            $city = htmlspecialchars($row['city_name']);
                            $area = htmlspecialchars($row['area_name']);
                            $date = $row['job_date'];
                            $status = htmlspecialchars($row['job_status']);
                            $work_status = htmlspecialchars($row['work_status']);
                            $fixed_issue = htmlspecialchars($row['fixed_issue']);
                            $bill_amount = $row['bill_amount'];
                            $payment_status = htmlspecialchars($row['payment_status']); // Fetching payment status
                            $professionalid = $row['mechanic_id'];
                            ?>

                            <tr>
                                <td><?php echo $sno++; ?></td>
                                <td><?php echo $user_Name; ?></td>
                                <td><?php echo $mach_Name; ?></td>
                                <td><?php echo $address . ', ' . $area . ', ' . $city; ?></td>
                                <td><?php echo $date; ?></td>
                                <td>
                                    <form method="post" action="">
                                        <input type="hidden" name="jobid" value="<?php echo $jobid; ?>">
                                        <select name="job_status" class="status-dropdown">
                                            <option value="Pending" <?php if ($status == 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="Accepted" <?php if ($status == 'Accepted') echo 'selected'; ?>>Accepted</option>
                                            <option value="Rejected" <?php if ($status == 'Rejected') echo 'selected'; ?>>Rejected</option>
                                        </select>
                                </td>
                                <td>
                                        <select name="work_status" class="status-dropdown">
                                            <option value="Pending" <?php if ($work_status == 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="In Progress" <?php if ($work_status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                            <option value="Completed" <?php if ($work_status == 'Completed') echo 'selected'; ?>>Completed</option>
                                        </select>
                                </td>
                                <td>
                                    <input type="text" name="fixed_issue" value="<?php echo $fixed_issue; ?>" class="status-dropdown" readonly>
                                </td>
                                <td>
                                ₹<?php echo number_format($bill_amount, 2); ?> 
                                </td>
                                <td>
                                    <!-- Payment Status Column -->
                                    <?php 
                                    if ($payment_status == 'Paid') {
                                        echo '<span style="color: green; font-weight: bold;">Paid</span>';
                                    } elseif ($payment_status == 'Pending') {
                                        echo '<span style="color: orange; font-weight: bold;">Pending</span>';
                                    } else {
                                        echo '<span style="color: red; font-weight: bold;">unpaid</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                        <input type="submit" name="update_status" value="Update" class="update-button">
                                    </form>
                                    <form method="post" action="" onsubmit="return confirm('Are you sure you want to delete this job request?');">
                                        <input type="hidden" name="jobid" value="<?php echo $jobid; ?>">
                                        <input type="submit" name="delete_job" value="Delete" class="delete-button">
                                    </form>
                                </td>
                            </tr>

                            <?php 
                        }
                    } else {
                        echo "<tr><td colspan='11'>No job requests found.</td></tr>"; // Adjusted column count to 11
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
