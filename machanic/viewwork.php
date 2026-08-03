<?php
include('../database.php');
session_start();
$msg = null;

// ─────────────────────────────────────────────
// Helper: run a prepared UPDATE, return bool
// ─────────────────────────────────────────────
function runUpdate(mysqli $conn, string $sql, string $types, ...$params): bool {
    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param($types, ...$params);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

// ── Accept job ───────────────────────────────
if (isset($_POST['accept'])) {
    $jobid       = (int) $_POST['jobid'];
    $fixed_issue = $_POST['fixed_issue'] ?? '';   // field absent on Accept form → default ''

    $ok  = runUpdate($connection,
        "UPDATE jobs SET job_status='Accepted', work_status='Pending', fixed_issue=? WHERE job_id=?",
        'si', $fixed_issue, $jobid);
    $msg = $ok ? "Job Accepted Successfully" : $connection->error;
}

// ── Reject job ───────────────────────────────
if (isset($_POST['reject'])) {
    $jobid = (int) $_POST['jobid'];

    $ok  = runUpdate($connection,
        "UPDATE jobs SET job_status='Rejected', work_status='Pending' WHERE job_id=?",
        'i', $jobid);
    $msg = $ok ? "Job Rejected Successfully" : $connection->error;
}

// ── Mark work as completed ───────────────────
if (isset($_POST['complete'])) {
    $jobid = (int) $_POST['jobid'];

    $ok  = runUpdate($connection,
        "UPDATE jobs SET work_status='Completed' WHERE job_id=?",
        'i', $jobid);
    $msg = $ok ? "Work Marked as Completed" : $connection->error;
}

// ── Generate Bill ────────────────────────────
if (isset($_POST['generate_bill'])) {
    $jobid        = (int)   $_POST['jobid'];
    $worked_hours = (float) $_POST['worked_hours'];
    $fixed_issue  = trim($_POST['fixed_issue']);
    $upi_id       = trim($_POST['upi_id']);

    // Fetch mechanic rate + admin commission via prepared statement
    $stmt = $connection->prepare(
        "SELECT p.rate_per_hour, a.commission_percent
         FROM jobs j
         INNER JOIN professional p ON j.job_machanic = p.mechanic_id
         INNER JOIN admin        a ON a.admin_id = 1
         WHERE j.job_id = ?"
    );
    $stmt->bind_param('i', $jobid);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $row                = $res->fetch_assoc();
        $rate_per_hour      = (float) $row['rate_per_hour'];
        $commission_percent = (float) $row['commission_percent'];

        $total_bill        = (int) round($worked_hours * $rate_per_hour);
        $admin_commission  = (int) round($total_bill * $commission_percent / 100);
        $mechanic_earnings = $total_bill - $admin_commission;

        $stmt->close();

        $ok  = runUpdate($connection,
            "UPDATE jobs
             SET bill_amount=?, fixed_issue=?, upi_id=?,
                 admin_commission=?, mechanic_earnings=?
             WHERE job_id=?",
            'isssii',
            $total_bill, $fixed_issue, $upi_id,
            $admin_commission, $mechanic_earnings, $jobid);
        $msg = $ok
            ? "Bill Generated Successfully! Total Bill: ₹$total_bill"
            : $connection->error;
    } else {
        $stmt->close();
        $msg = "Error fetching mechanic's rate.";
    }
}

// ── Safe alert message ───────────────────────
if ($msg) {
    $safe_msg = addslashes(htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'));
    echo "<script>alert('$safe_msg');</script>";
}

include('machanicheader.php');
?>

<style>
    /* ── Page ── */
    body {
        background-color: #f0f8ff;
        font-family: 'Arial', sans-serif;
        color: #333;
        margin: 0;
        padding: 0;
    }

    /* ── Layout ── */
    .container {
        max-width: 100%;
        margin: auto;
        padding: 24px 20px;
    }

    /* ── Card ── */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        overflow: hidden;
    }
    .card-header {
        background-color: #343a40;
        color: white;
        font-size: 1.4rem;
        font-weight: 600;
        padding: 18px 24px;
    }
    .card-header h3 { margin: 0; font-size: 1.4rem; }
    .card-body { padding: 20px; overflow-x: auto; }

    /* ── Table wrapper ── */
    .table-responsive-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* ── Table ── */
    .table {
        width: 100%;
        min-width: 1100px;
        background-color: white;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        table-layout: auto;
    }

    /* ── Column width hints ── */
    .col-sno      { width: 48px;  min-width: 48px;  }
    .col-name     { width: 110px; min-width: 90px;  }
    .col-address  { width: 150px; min-width: 120px; }
    .col-contact  { width: 115px; min-width: 100px; white-space: nowrap; }
    .col-date     { width: 130px; min-width: 110px; white-space: nowrap; }
    .col-status   { width: 90px;  min-width: 80px;  }
    .col-action   { width: 120px; min-width: 110px; }
    .col-wstatus  { width: 90px;  min-width: 80px;  }
    .col-complete { width: 110px; min-width: 100px; }
    .col-bill-gen { width: 180px; min-width: 170px; }
    .col-amount   { width: 90px;  min-width: 80px;  white-space: nowrap; }
    .col-final    { width: 120px; min-width: 110px; }
    .col-payment  { width: 95px;  min-width: 85px;  }
    .col-invoice  { width: 100px; min-width: 90px;  }

    /* ── Header ── */
    .table thead tr th {
        background-color: #343a40;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 13px 10px;
        text-align: center;
        border: none;
        white-space: nowrap;
    }

    /* ── Body cells ── */
    .table tbody td {
        padding: 12px 10px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
        font-size: 0.875rem;
        color: #444;
    }

    /* ── Row hover & stripe ── */
    .table tbody tr:last-child td { border-bottom: none; }
    .table-striped tbody tr:nth-child(odd) td { background-color: #f8f9fa; }
    .table tbody tr:hover td { background-color: #eef4ff; transition: background 0.15s; }

    /* ── Buttons ── */
    .btn {
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: opacity 0.15s, transform 0.1s;
        white-space: nowrap;
    }
    .btn:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }
    .btn-sm    { padding: 5px 12px; font-size: 0.78rem; }
    .btn-block { display: block; width: 100%; }

    .btn-success   { background-color: #28a745; color: #fff; }
    .btn-danger    { background-color: #dc3545; color: #fff; }
    .btn-primary   { background-color: #007bff; color: #fff; }
    .btn-info      { background-color: #17a2b8; color: #fff; }
    .btn-secondary { background-color: #6c757d; color: #fff; }

    /* Action cell */
    .action-form { display: flex; flex-direction: column; gap: 5px; align-items: center; }

    /* ── Status badges ── */
    .badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-pending   { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }
    .badge-accepted  { background: #d1e7dd; color: #0a5c36; border: 1px solid #86cfac; }
    .badge-rejected  { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    .badge-completed { background: #cff4fc; color: #055160; border: 1px solid #9eeaf9; }
    .badge-progress  { background: #e0cffc; color: #4a148c; border: 1px solid #c39fe8; }

    /* ── Amount cells ── */
    .amount-value { font-weight: 600; color: #333; font-size: 0.92rem; }

    /* ── Final Amount badge ── */
    .final-amount {
        display: inline-block;
        background-color: #e8f5e9;
        color: #1b5e20;
        font-weight: 700;
        font-size: 0.92rem;
        padding: 5px 12px;
        border-radius: 20px;
        border: 1px solid #a5d6a7;
    }

    /* ── Payment status ── */
    .text-success { color: #198754 !important; font-weight: 600; }
    .text-danger  { color: #dc3545 !important; font-weight: 600; }

    /* ── Generate bill form ── */
    .bill-form input,
    .bill-form textarea {
        font-size: 0.8rem;
        padding: 5px 8px;
        border: 1px solid #ced4da;
        border-radius: 5px;
        width: 100%;
        box-sizing: border-box;
        margin-bottom: 6px;
    }
    .bill-form textarea { resize: vertical; min-height: 52px; }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Request For Work</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive-wrapper">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="col-sno">S.No</th>
                                    <th class="col-name">User Name</th>
                                    <th class="col-address">User Address</th>
                                    <th class="col-contact">User Contact</th>
                                    <th class="col-date">Request Date</th>
                                    <th class="col-status">Request Status</th>
                                    <th class="col-action">Action</th>
                                    <th class="col-wstatus">Work Status</th>
                                    <th class="col-complete">Mark as Complete</th>
                                    <th class="col-bill-gen">Generate Bill</th>
                                    <th class="col-amount">Bill Amount</th>
                                    <th class="col-final">Final Amount</th>
                                    <th class="col-payment">Payment Status</th>
                                    <th class="col-invoice">Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sno        = 1;
                                $machanicid = (int) $_SESSION["proff_id"];

                                // Fetch admin commission once
                                $comm_stmt = $connection->prepare("SELECT commission_percent FROM admin WHERE admin_id = 1");
                                $comm_stmt->execute();
                                $comm_res = $comm_stmt->get_result();
                                $commission_percent = ($comm_res && $comm_res->num_rows > 0)
                                    ? (float) $comm_res->fetch_assoc()['commission_percent']
                                    : 10;
                                $comm_stmt->close();

                                // Fetch jobs for this mechanic
                                $stmt = $connection->prepare(
                                    "SELECT j.*, u.user_Fullname, u.user_address, u.user_city, u.user_contact
                                     FROM jobs j
                                     INNER JOIN user u ON u.user_id = j.user_id
                                     WHERE j.job_machanic = ?"
                                );
                                $stmt->bind_param('i', $machanicid);
                                $stmt->execute();
                                $results = $stmt->get_result();

                                if ($results && $results->num_rows > 0):
                                    while ($row = $results->fetch_object()):
                                        $jobid          = (int)   $row->job_id;
                                        $user_Name      = $row->user_Fullname;
                                        $address        = $row->user_address;
                                        $city           = $row->user_city;
                                        $Contact        = $row->user_contact;
                                        $date           = $row->job_date;
                                        $status         = $row->job_status;
                                        $work_status    = $row->work_status;
                                        $bill_amount    = (int) $row->bill_amount;
                                        $fixed_issue    = $row->fixed_issue;
                                        $upi_id         = $row->upi_id;
                                        $payment_status = $row->payment_status;

                                        // Final amount after admin commission
                                        if ($bill_amount > 0) {
                                            $mechanic_earnings = ((int)$row->mechanic_earnings > 0)
                                                ? (int) $row->mechanic_earnings
                                                : (int) round($bill_amount - ($bill_amount * $commission_percent / 100));
                                        } else {
                                            $mechanic_earnings = 0;
                                        }

                                        // Badge classes
                                        $badge_class = 'badge-pending';
                                        if ($status === 'Accepted') $badge_class = 'badge-accepted';
                                        elseif ($status === 'Rejected') $badge_class = 'badge-rejected';

                                        $wbadge = 'badge-pending';
                                        if ($work_status === 'Completed')   $wbadge = 'badge-completed';
                                        elseif ($work_status === 'In Progress') $wbadge = 'badge-progress';
                                ?>
                                <tr>
                                    <!-- S.No -->
                                    <td><?= $sno++ ?></td>

                                    <!-- User Name -->
                                    <td><?= htmlspecialchars($user_Name, ENT_QUOTES, 'UTF-8') ?></td>

                                    <!-- Address -->
                                    <td><?= htmlspecialchars($address . ', ' . $city, ENT_QUOTES, 'UTF-8') ?></td>

                                    <!-- Contact -->
                                    <td><?= htmlspecialchars($Contact, ENT_QUOTES, 'UTF-8') ?></td>

                                    <!-- Date -->
                                    <td><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?></td>

                                    <!-- Request Status -->
                                    <td>
                                        <span class="badge-status <?= $badge_class ?>">
                                            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <!-- Accept / Reject -->
                                    <td>
                                        <form method="post" action="" class="action-form">
                                            <input type="hidden" name="jobid" value="<?= $jobid ?>">
                                            <?php if ($status === 'Pending' || $status === 'Rejected'): ?>
                                                <button type="submit" name="accept" class="btn btn-success btn-sm">Accept</button>
                                                <button type="submit" name="reject" class="btn btn-danger btn-sm">Reject</button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-secondary btn-sm" disabled>Accepted</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>

                                    <!-- Work Status -->
                                    <td>
                                        <span class="badge-status <?= $wbadge ?>">
                                            <?= htmlspecialchars($work_status, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <!-- Mark as Complete -->
                                    <td>
                                        <?php if ($status === 'Accepted' && $work_status === 'Pending'): ?>
                                            <form method="post" action="">
                                                <input type="hidden" name="jobid" value="<?= $jobid ?>">
                                                <button type="submit" name="complete" class="btn btn-primary btn-sm">Mark as Complete</button>
                                            </form>
                                        <?php else: echo "-"; endif; ?>
                                    </td>

                                    <!-- Generate Bill -->
                                    <td>
                                        <?php if ($work_status === 'Completed' && $bill_amount === 0): ?>
                                            <form method="post" action="" class="bill-form">
                                                <input type="hidden" name="jobid" value="<?= $jobid ?>">
                                                <input type="number" name="worked_hours" placeholder="Hours Worked" min="0.5" step="0.5" required>
                                                <textarea name="fixed_issue" placeholder="Describe the fixed issue" required><?= htmlspecialchars($fixed_issue, ENT_QUOTES, 'UTF-8') ?></textarea>
                                                <input type="text" name="upi_id" placeholder="Enter UPI ID" required value="<?= htmlspecialchars($upi_id ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" name="generate_bill" class="btn btn-success btn-block">Generate Bill</button>
                                            </form>
                                        <?php else: echo "-"; endif; ?>
                                    </td>

                                    <!-- Bill Amount -->
                                    <td><?= $bill_amount > 0 ? "&#8377;$bill_amount" : "-" ?></td>

                                    <!-- Final Amount (after commission) -->
                                    <td>
                                        <?php if ($bill_amount > 0): ?>
                                            <span class="final-amount">&#8377;<?= $mechanic_earnings ?></span>
                                        <?php else: echo "-"; endif; ?>
                                    </td>

                                    <!-- Payment Status -->
                                    <td>
                                        <?= $payment_status === 'Paid'
                                            ? '<span class="text-success">Paid</span>'
                                            : '<span class="text-danger">Not Paid</span>' ?>
                                    </td>

                                    <!-- Invoice -->
                                    <td>
                                        <?php if ($bill_amount > 0): ?>
                                            <form method="post" action="print_bill.php" target="_blank">
                                                <input type="hidden" name="jobid" value="<?= $jobid ?>">
                                                <button type="submit" class="btn btn-info btn-sm">Send Invoice</button>
                                            </form>
                                        <?php else: echo "-"; endif; ?>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="14" class="text-center">No job requests found.</td>
                                </tr>
                                <?php
                                endif;
                                $stmt->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>