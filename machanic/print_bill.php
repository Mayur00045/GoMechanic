<?php
include('../database.php');

if (!isset($_POST['jobid'])) {
    die("Invalid request.");
}

$jobid = $_POST['jobid'];

// Fetch job details
$query = "SELECT jobs.*, user.user_Fullname, user.user_address, user.user_city, user.user_contact, 
                 professional.mechanic_Fullname, professional.mechanic_contact, professional.rate_per_hour 
          FROM jobs
          INNER JOIN user ON jobs.user_id = user.user_id
          INNER JOIN professional ON jobs.job_machanic = professional.mechanic_id
          WHERE jobs.job_id = '$jobid'";

$result = mysqli_query($connection, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Job details not found.");
}

$job = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .invoice-box {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0px 0px 10px #ccc;
            text-align: left;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 10px;
            text-align: center;
            background: #28a745;
            color: white;
            border: none;
            margin-top: 10px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #218838;
        }
        .center {
            text-align: center;
        }
        .upi-id {
            margin-top: 20px;
            text-align: center;
        }
        .upi-id input {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <h2>Job Invoice</h2>
    <h3>Invoice ID: <?php echo $jobid; ?></h3>

    <table>
        <tr>
            <th colspan="2">Customer Details</th>
        </tr>
        <tr>
            <td><strong>Name:</strong></td>
            <td><?php echo htmlspecialchars($job['user_Fullname']); ?></td>
        </tr>
        <tr>
            <td><strong>Address:</strong></td>
            <td><?php echo htmlspecialchars($job['user_address'] . ', ' . $job['user_city']); ?></td>
        </tr>
        <tr>
            <td><strong>Contact:</strong></td>
            <td><?php echo htmlspecialchars($job['user_contact']); ?></td>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="2">Mechanic Details</th>
        </tr>
        <tr>
            <td><strong>Name:</strong></td>
            <td><?php echo htmlspecialchars($job['mechanic_Fullname']); ?></td>
        </tr>
        <tr>
            <td><strong>Contact:</strong></td>
            <td><?php echo htmlspecialchars($job['mechanic_contact']); ?></td>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="2">Job Details</th>
        </tr>
        <tr>
            <td><strong>Job Date:</strong></td>
            <td><?php echo $job['job_date']; ?></td>
        </tr>
        <tr>
            <td><strong>Work Status:</strong></td>
            <td><?php echo $job['work_status']; ?></td>
        </tr>
        <tr>
            <td><strong>Hours Worked:</strong></td>
            <td><?php echo round($job['bill_amount'] / $job['rate_per_hour'], 2); ?> hours</td>
        </tr>
        <tr>
            <td><strong>Rate Per Hour:</strong></td>
            <td><?php echo $job['rate_per_hour']; ?> Rupees</td>
        </tr>
        <tr>
            <td><strong>Total Bill:</strong></td>
            <td><strong><?php echo $job['bill_amount']; ?> Rupees</strong></td>
        </tr>
    </table>

    <!-- Fixed Issue Section -->
    <?php if (!empty($job['fixed_issue'])): ?>
    <table>
        <tr>
            <th colspan="2">Fixed Issue</th>
        </tr>
        <tr>
            <td colspan="2"><?php echo htmlspecialchars($job['fixed_issue']); ?></td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- UPI ID Section (Initially hidden) -->
    <?php if (!empty($job['upi_id'])): ?>
    <table>
        <tr>
            <th colspan="2">UPI ID For Payment </th>
        </tr>
        <tr>
            <td colspan="2"><?php echo htmlspecialchars($job['upi_id']); ?></td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- Print Button -->
    <button class="btn" onclick="showUPISection()">Print Bill</button>

    <p class="center">Thank you for your service!</p>
</div>

<script>
    function showUPISection() {
        // Show the UPI ID section after clicking "Print Bill"
        document.getElementById("upi-section").style.display = "block";
        // Trigger the print functionality
        window.print();
    }
</script>

</body>
</html>
