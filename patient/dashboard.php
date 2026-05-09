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

$medications = Database::fetchAll(
    "SELECT * FROM medications WHERE patient_id = ?",
    [$patient['id']],
    'i'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Maharlika General Hospital</title>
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
            <div>  Notifications</div>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>My Health Profile</h1>
            <p>Patient Number: <?= htmlspecialchars($patient['patient_number']) ?></p>
        </div>

        <div class="bento-grid">
            <div class="bento-card">
                <h3>Personal Information</h3>
                <div style="display: grid; gap: 0.75rem; margin-top: 1rem;">
                    <div><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></div>
                    <div><strong>Age:</strong> <?= $patient['age'] ?> years</div>
                    <div><strong>Gender:</strong> <?= htmlspecialchars($patient['gender']) ?></div>
                    <div><strong>Blood Type:</strong> <?= htmlspecialchars($patient['blood_type']) ?></div>
                    <div><strong>Ward:</strong> <?= htmlspecialchars($patient['ward']) ?></div>
                </div>
            </div>

            <div class="bento-card">
                <h3>Activity Tracker</h3>
                <div style="margin-top: 1rem;">
                    <div style="margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span>Steps Today</span>
                            <strong>5,420 / 8,000</strong>
                        </div>
                        <div style="background: var(--cream); height: 10px; border-radius: 5px; overflow: hidden;">
                            <div style="background: var(--primary-purple); height: 100%; width: 68%;"></div>
                        </div>
                    </div>
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span>Water Intake</span>
                            <strong>1.5L / 2L</strong>
                        </div>
                        <div style="background: var(--cream); height: 10px; border-radius: 5px; overflow: hidden;">
                            <div style="background: var(--accent); height: 100%; width: 75%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bento-card">
                <h3>Nutrition</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 1rem;">
                    <div style="text-align: center; padding: 1rem; background: var(--cream); border-radius: 8px;">
                        <div style="font-size: 1.5rem; color: var(--primary-purple); font-weight: bold;">1,850</div>
                        <div style="font-size: 0.9rem;">Calories</div>
                    </div>
                    <div style="text-align: center; padding: 1rem; background: var(--cream); border-radius: 8px;">
                        <div style="font-size: 1.5rem; color: var(--primary-purple); font-weight: bold;">65g</div>
                        <div style="font-size: 0.9rem;">Protein</div>
                    </div>
                    <div style="text-align: center; padding: 1rem; background: var(--cream); border-radius: 8px;">
                        <div style="font-size: 1.5rem; color: var(--primary-purple); font-weight: bold;">45g</div>
                        <div style="font-size: 0.9rem;">Fiber</div>
                    </div>
                </div>
            </div>

            <div class="bento-card" style="grid-column: span 2;">
                <h3>Billing & Payments</h3>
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

            <div class="bento-card">
                <h3>Current Medications</h3>
                <div style="margin-top: 1rem;">
                    <?php foreach ($medications as $med): ?>
                    <div style="padding: 1rem; background: var(--cream); border-radius: 8px; margin-bottom: 0.75rem;">
                        <div style="font-weight: bold; color: var(--primary-purple);"><?= htmlspecialchars($med['medication_name']) ?></div>
                        <div style="font-size: 0.9rem; margin-top: 0.25rem;"><?= htmlspecialchars($med['dosage']) ?> - <?= htmlspecialchars($med['frequency']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
