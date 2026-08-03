<?php
session_start();

include('../database.php');

if (!isset($_GET['job_id'])) {
    die("Invalid request.");
}

$jobid = $_GET['job_id'];  // Getting the job ID from the URL

// Prepare the SQL query to prevent SQL injection
$query = "SELECT jobs.*, user.user_Fullname, user.user_address, user.user_city, user.user_contact, 
                 professional.mechanic_Fullname, professional.mechanic_contact, professional.rate_per_hour,
                 jobs.qr_code_image_path, jobs.fixed_issue, jobs.upi_id
          FROM jobs
          INNER JOIN user ON jobs.user_id = user.user_id
          INNER JOIN professional ON jobs.job_machanic = professional.mechanic_id
          WHERE jobs.job_id = ?";

// Prepare and bind
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $jobid);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    die("Job details not found.");
}

$job = $result->fetch_assoc();

// QR code image path
$qr_image_path = $job['qr_code_image_path'] ?? ''; // Fetch the path from the database if available

// Payment success message
$payment_success_message = "";
if (isset($_SESSION['payment_success'])) {
    $payment_success_message = $_SESSION['payment_success'];
    unset($_SESSION['payment_success']); // Clear session variable after displaying the message
}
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
        .qr-code {
            text-align: center;
            margin-top: 20px;
        }
        .fixed-issue, .upi-id {
            margin-top: 20px;
            text-align: center;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            text-align: center;
            border: 1px solid #28a745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <?php if ($payment_success_message): ?>
    <div class="success-message">
        <strong><?php echo $payment_success_message; ?></strong>
    </div>
    <?php endif; ?>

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
    <div class="fixed-issue">
        <h3>Fixed Issue</h3>
        <p><?php echo htmlspecialchars($job['fixed_issue']); ?></p>
    </div>
    <?php endif; ?>

    <!-- UPI ID Section -->
    <?php if (!empty($job['upi_id'])): ?>
    <div class="upi-id">
        <h3>UPI ID For Payment</h3>
        <p><?php echo htmlspecialchars($job['upi_id']); ?></p>
    </div>
    <?php endif; ?>

    <!-- Confirm Payment Button -->
    <form method="POST" action="process_payment.php">
        <input type="hidden" name="jobid" value="<?php echo $jobid; ?>">
        <button type="submit" class="btn">Confirm Payment</button>
    </form>

    <button class="btn" onclick="window.print()">Print Bill</button>

</div>

</body>
</html>
