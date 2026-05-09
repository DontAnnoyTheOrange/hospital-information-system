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

$medications = Database::fetchAll(
    "SELECT * FROM medications WHERE patient_id = ? AND end_date >= CURDATE()",
    [$patient['id']],
    'i'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Reminders - Maharlika General Hospital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"> Maharlika<br>General Hospital</div>
        <ul class="nav-links">
            <li><a href="dashboard.php">My Health Profile</a></li>
            <li><a href="billing.php"> Billing & Payments</a></li>
            <li><a href="reminders.php"> Daily Reminders</a></li>
            <li><a href="feedback.php"> Feedback</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="nav-user">
            <div><strong><?= htmlspecialchars($user['name']) ?></strong></div>
            <div> Notifications</div>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Daily Reminders</h1>
        </div>

        <div class="bento-grid">
            <div class="bento-card">
                <h3>Medication Schedule</h3>
                <?php foreach ($medications as $med): ?>
                <div style="padding: 1rem; background: var(--cream); border-radius: 8px; margin-bottom: 0.75rem;">
                    <div style="font-weight: bold; color: var(--primary-purple);"><?= htmlspecialchars($med['medication_name']) ?></div>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;"><?= htmlspecialchars($med['dosage']) ?> - <?= htmlspecialchars($med['frequency']) ?></div>
                    <div style="font-size: 0.85rem; color: #666; margin-top: 0.25rem;">Until: <?= date('M d, Y', strtotime($med['end_date'])) ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="bento-card">
                <h3>Health Tips</h3>
                <div style="padding: 1rem; background: var(--cream); border-radius: 8px; margin-bottom: 0.75rem;">
                    <div style="font-weight: bold;"> Stay Hydrated</div>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;">Drink at least 8 glasses of water daily</div>
                </div>
                <div style="padding: 1rem; background: var(--cream); border-radius: 8px; margin-bottom: 0.75rem;">
                    <div style="font-weight: bold;"> Daily Exercise</div>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;">Walk for 30 minutes each day</div>
                </div>
                <div style="padding: 1rem; background: var(--cream); border-radius: 8px;">
                    <div style="font-weight: bold;"> Balanced Diet</div>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;">Include fruits and vegetables in every meal</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
