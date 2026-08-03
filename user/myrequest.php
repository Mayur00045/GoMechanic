<?php
include('userheader.php');
require '../database.php';
session_start();

$user_id = $_SESSION["user_id"];

// Function to handle payment (simulated in this case)
function processPayment($job_id, $bill_amount) {
    global $connection;
    $query = "UPDATE jobs SET job_status = 'Paid', work_status = 'Completed' WHERE job_id = '$job_id'";
    mysqli_query($connection, $query);
    return "Payment of ₹$bill_amount for Job ID $job_id was successful!";
}

$payment_message = '';
if (isset($_POST['pay_job'])) {
    $job_id = $_POST['job_id'];
    $bill_amount = $_POST['bill_amount'];
    $payment_message = processPayment($job_id, $bill_amount);
}
?>

<div class="registrationbox">
    <div class="comboprofessionaldata">
        <h2>View Request History</h2>
        <div class="bidsinformation">
            <table class="job-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Mechanic Name</th>
                        <th>Mechanic Address</th>
                        <th>Request Date</th>
                        <th>Request Status</th>
                        <th>Work Status</th>
                        <th>Bill Amount</th>
                        <th>Feedback</th>
                        <th>Pay</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT jobs.job_id, jobs.job_status, jobs.work_status, jobs.job_date, jobs.bill_amount,
                                     professional.mechanic_Fullname, professional.mechanic_address, professional.mechanic_id,
                                     cities.city_name, city_area.area_name
                              FROM jobs
                              INNER JOIN professional ON professional.mechanic_id = jobs.job_machanic
                              INNER JOIN city_area ON city_area.area_id = professional.machanic_city_area
                              INNER JOIN cities ON cities.city_id = professional.mechanic_city
                              WHERE jobs.user_id = '$user_id'";

                    $results = mysqli_query($connection, $query);
                    $sno = 1;

                    if ($results && mysqli_num_rows($results) > 0) {
                        while ($row = mysqli_fetch_assoc($results)) {
                            $jobid = $row['job_id'];
                            $mach_Name = htmlspecialchars($row['mechanic_Fullname']);
                            $address = htmlspecialchars($row['mechanic_address']);
                            $city = htmlspecialchars($row['city_name']);
                            $area = htmlspecialchars($row['area_name']);
                            $date = $row['job_date'];
                            $status = htmlspecialchars($row['job_status']);
                            $work_status = htmlspecialchars($row['work_status']);
                            $bill_amount = $row['bill_amount'];
                            $professionalid = $row['mechanic_id'];
                            ?>
                            <tr>
                                <td class="sno-column"><?php echo $sno++; ?></td>
                                <td class="name-column"><?php echo $mach_Name; ?></td>
                                <td class="address-column"><?php echo "$address, $area, $city"; ?></td>
                                <td class="date-column"><?php echo $date; ?></td>
                                <td class="status-column"><span class="status-label"><?php echo $status; ?></span></td>
                                <td class="work-status-column"><span class="status-label"><?php echo $work_status; ?></span></td>
                                <td class="bill-column">₹<?php echo number_format($bill_amount, 2); ?></td>
                                <td class="feedback-column"><a href="placefeedback.php?professional=<?php echo $professionalid; ?>" class="feedback-link">Give Feedback</a></td>
                                <td class="pay-column">
                                    <?php if ($status !== 'Paid'): ?>
                                        <form method="GET" action="print_bill.php">
                                            <input type="hidden" name="job_id" value="<?php echo $jobid; ?>">
                                            <button type="submit" class="pay-button">Pay</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="paid-label">Paid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                        }
                    } else {
                        echo "<tr><td colspan='9'>No job requests found.</td></tr>";
                    } 
                    ?>
                </tbody>
            </table>
        </div>
        <?php if ($payment_message): ?>
            <div id="payment-popup" class="payment-popup">
                <div class="popup-content">
                    <h3>Payment Status</h3>
                    <p><?php echo $payment_message; ?></p>
                    <button onclick="document.getElementById('payment-popup').style.display='none'">Close</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('footer.php'); ?>

<!-- Styles -->
<style>
    .registrationbox, .comboprofessionaldata {
        background-color: #f0f8ff; 
        color: white;
        padding: 20px;
        border-radius: 10px;
    }

    .job-table {
        width: 100%;
        border-collapse: collapse;
    }

    .job-table th, .job-table td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
        color: black; /* Apply black color to all text in the table */
    }

    .job-table th {
        background-color: #4CAF50;
        color: white;
    }

    /* Specific black text for columns */
    .sno-column, .name-column, .address-column, .date-column, .status-column, .work-status-column, .bill-column, .feedback-column, .pay-column {
        color: black; /* Ensures text is black in each of these columns */
    }

    .status-label {
        padding: 6px 12px;
        font-size: 14px;
        border-radius: 4px;
        font-weight: bold;
    }

    .pay-button {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        font-size: 14px;
        border-radius: 4px;
    }

    .paid-label {
        color: green;
        font-weight: bold;
        font-size: 16px;
    }

    #payment-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        display: none;
    }

    .popup-content {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .popup-content button {
        padding: 10px 20px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
</style>
