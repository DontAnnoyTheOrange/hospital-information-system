<?php
require_once '../includes/Auth.php';
require_once '../includes/Database.php';

Auth::requireRole('patient');
$user = Auth::getUser();

$patient = Database::fetchOne(
    "SELECT p.* FROM patients p WHERE p.user_id = ?",
    [$user['id']],
    'i'
);

$billing = Database::fetchAll(
    "SELECT * FROM billing WHERE patient_id = ?",
    [$patient['id']],
    'i'
);

$totalBilling = array_sum(array_column($billing, 'amount'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing & Payments - Maharlika General Hospital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"> Maharlika<br>General Hospital</div>
        <ul class="nav-links">
            <li><a href="dashboard.php"> My Health Profile</a></li>
            <li><a href="billing.php"> Billing & Payments</a></li>
            <li><a href="reminders.php"> Daily Reminders</a></li>
            <li><a href="feedback.php"> Feedback</a></li>
            <li><a href="logout.php"> Logout</a></li>
        </ul>
        <div class="nav-user">
            <div><strong><?= htmlspecialchars($user['name']) ?></strong></div>
            <div> Notifications</div>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Billing & Payments</h1>
        </div>

        <div class="bento-card">
            <h3>Payment History</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($billing as $bill): ?>
                    <tr>
                        <td><?= htmlspecialchars($bill['service_name']) ?></td>
                        <td>₱<?= number_format($bill['amount'], 2) ?></td>
                        <td><?= date('M d, Y', strtotime($bill['date'])) ?></td>
                        <td class="status-<?= strtolower($bill['status']) ?>"><?= htmlspecialchars($bill['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight: bold; background: var(--cream);">
                        <td>TOTAL</td>
                        <td>₱<?= number_format($totalBilling, 2) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
