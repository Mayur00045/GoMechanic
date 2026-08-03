<?php
include('adminheader.php');
require '../database.php';

// Fetch admin commission rate
$admin = mysqli_fetch_assoc(mysqli_query($connection, "SELECT commission_percent FROM admin WHERE admin_id = 1"));
$commission_rate = $admin['commission_percent'];

// Date Filters
$from_date = $_GET['from_date'] ?? '';
$to_date   = $_GET['to_date'] ?? '';

$date_condition = "";

if (!empty($from_date) && !empty($to_date)) {
    $date_condition = " AND DATE(j.job_date) BETWEEN '$from_date' AND '$to_date' ";
}

// Summary totals
$total_billed     = 0;
$total_commission = 0;
$total_received   = 0;
$total_pending    = 0;

// Fetch all billed jobs with filters
$query = "
    SELECT j.job_id, j.job_date, j.bill_amount, j.payment_status,
           j.admin_commission, j.mechanic_earnings,
           u.user_Fullname AS customer_name,
           p.mechanic_Fullname AS mechanic_name
    FROM jobs j
    LEFT JOIN user u ON j.user_id = u.user_id
    LEFT JOIN professional p ON j.job_machanic = p.mechanic_id
    WHERE j.bill_amount > 0 $date_condition
    ORDER BY j.job_date DESC
";

$result = mysqli_query($connection, $query);

$jobs = [];

while ($row = mysqli_fetch_assoc($result)) {

    // Calculate commission if not stored
    if ($row['admin_commission'] == 0 && $row['bill_amount'] > 0) {
        $row['admin_commission']  = round($row['bill_amount'] * $commission_rate / 100);
        $row['mechanic_earnings'] = $row['bill_amount'] - $row['admin_commission'];
    }

    $total_billed     += $row['bill_amount'];
    $total_commission += $row['admin_commission'];

    if ($row['payment_status'] === 'Paid') {
        $total_received += $row['admin_commission'];
    } else {
        $total_pending += $row['admin_commission'];
    }

    $jobs[] = $row;
}
?>

<style>
    .earnings-wrapper {
        padding: 30px 20px;
        background: #f4f6f9;
        min-height: calc(100vh - 60px);
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 25px;
    }

    .page-title span {
        color: #28a745;
    }

    /* Summary Cards */
    .summary-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 35px;
    }

    .card-box {
        flex: 1 1 160px;
        background: #fff;
        border-radius: 12px;
        padding: 20px 18px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        text-align: center;
        border-top: 4px solid #ccc;
    }

    .card-box.blue   { border-top-color: #007bff; }
    .card-box.green  { border-top-color: #28a745; }
    .card-box.teal   { border-top-color: #17a2b8; }
    .card-box.orange { border-top-color: #fd7e14; }
    .card-box.red    { border-top-color: #dc3545; }

    .card-box .card-label {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 8px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-box .card-value {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .card-box .card-icon {
        font-size: 28px;
        margin-bottom: 8px;
    }

    /* Table */
    .table-section {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .table-section h5 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 18px;
        font-size: 18px;
    }

    .table thead th {
        background-color: #2c3e50;
        color: #fff;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .table tbody tr:hover {
        background-color: #f0fff4;
    }

    .badge-paid {
        background: #d4edda;
        color: #155724;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-unpaid {
        background: #f8d7da;
        color: #721c24;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .commission-cell {
        color: #28a745;
        font-weight: 700;
    }

    .no-data {
        text-align: center;
        color: #aaa;
        padding: 40px 0;
        font-size: 16px;
    }
</style>

<div class="earnings-wrapper">

    <div class="page-title">
        &#8377; <span>Earnings Dashboard</span>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">

        <div class="card-box blue">
            <div class="card-icon">💼</div>
            <div class="card-label">Total Billed</div>
            <div class="card-value">
                &#8377;<?= number_format($total_billed) ?>
            </div>
        </div>

        <div class="card-box teal">
            <div class="card-icon">📊</div>
            <div class="card-label">Commission Rate</div>
            <div class="card-value">
                <?= $commission_rate ?>%
            </div>
        </div>

        <div class="card-box green">
            <div class="card-icon">💰</div>
            <div class="card-label">Total Commission</div>
            <div class="card-value">
                &#8377;<?= number_format($total_commission) ?>
            </div>
        </div>

        <div class="card-box orange">
            <div class="card-icon">✅</div>
            <div class="card-label">Received (Paid)</div>
            <div class="card-value">
                &#8377;<?= number_format($total_received) ?>
            </div>
        </div>

        <div class="card-box red">
            <div class="card-icon">⏳</div>
            <div class="card-label">Pending (Unpaid)</div>
            <div class="card-value">
                &#8377;<?= number_format($total_pending) ?>
            </div>
        </div>

    </div>

    <!-- Date Filter -->
    <div class="table-section">

        <h5>📅 Filter Transactions</h5>

        <form method="GET" class="row align-items-end">

            <div class="col-md-3 mb-2">
                <label style="font-weight:600;">From Date</label>
                <input type="date"
                       name="from_date"
                       value="<?= htmlspecialchars($from_date) ?>"
                       class="form-control">
            </div>

            <div class="col-md-3 mb-2">
                <label style="font-weight:600;">To Date</label>
                <input type="date"
                       name="to_date"
                       value="<?= htmlspecialchars($to_date) ?>"
                       class="form-control">
            </div>

            <div class="col-md-3 mb-2">
                <button type="submit" class="btn btn-success w-100">
                    🔍 Filter
                </button>
            </div>

            <div class="col-md-3 mb-2">
                <a href="earnings.php" class="btn btn-secondary w-100">
                    ♻ Reset
                </a>
            </div>

        </form>

    </div>

    <!-- Earnings Table -->
    <div class="table-section">

        <h5>&#8377; Job-wise Earnings Breakdown</h5>

        <?php if (empty($jobs)): ?>

            <div class="no-data">
                No billed jobs found yet.
            </div>

        <?php else: ?>

        <div class="table-responsive">

            <table class="table table-bordered table-hover" style="font-size:14px;">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Job ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Mechanic</th>
                        <th>Bill Amount</th>
                        <th>Admin Commission (<?= $commission_rate ?>%)</th>
                        <th>Mechanic Earnings</th>
                        <th>Payment</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $sr = 1; ?>

                    <?php foreach ($jobs as $job): ?>

                    <tr>

                        <td><?= $sr++ ?></td>

                        <td>
                            <strong>#<?= $job['job_id'] ?></strong>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($job['job_date'])) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($job['customer_name'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($job['mechanic_name'] ?? 'N/A') ?>
                        </td>

                        <td>
                            &#8377;<?= number_format($job['bill_amount']) ?>
                        </td>

                        <td class="commission-cell">
                            &#8377;<?= number_format($job['admin_commission']) ?>
                        </td>

                        <td>
                            &#8377;<?= number_format($job['mechanic_earnings']) ?>
                        </td>

                        <td>

                            <?php if ($job['payment_status'] === 'Paid'): ?>

                                <span class="badge-paid">
                                    &#10003; Paid
                                </span>

                            <?php else: ?>

                                <span class="badge-unpaid">
                                    &#10007; Unpaid
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

                <tfoot>

                    <tr style="background:#f8f9fa; font-weight:700;">

                        <td colspan="5" class="text-right">
                            Totals:
                        </td>

                        <td>
                            &#8377;<?= number_format($total_billed) ?>
                        </td>

                        <td class="commission-cell">
                            &#8377;<?= number_format($total_commission) ?>
                        </td>

                        <td>
                            &#8377;<?= number_format($total_billed - $total_commission) ?>
                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>

        <?php endif; ?>

    </div>

</div>

<?php include('footer.php'); ?>