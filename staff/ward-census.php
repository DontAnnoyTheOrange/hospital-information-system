<?php
require_once '../includes/Auth.php';
require_once '../includes/Database.php';

Auth::requireRole('staff');
$user = Auth::getUser();

$wardCensus = Database::fetchAll("
    SELECT p.ward, COUNT(*) as patient_count, 
           GROUP_CONCAT(u.name SEPARATOR ', ') as patients
    FROM patients p
    JOIN users u ON p.user_id = u.id
    GROUP BY p.ward
    ORDER BY p.ward
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward Census - Maharlika General Hospital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">🏥 Maharlika<br>General Hospital</div>
        <ul class="nav-links">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="patients.php">👥 Patient Directory</a></li>
            <li><a href="medication.php">💊 Medication (MAR)</a></li>
            <li><a href="ward-census.php">🏥 Ward Census</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
        <div class="nav-user">
            <div><strong><?= htmlspecialchars($user['name']) ?></strong></div>
            <div>Staff ID: <?= htmlspecialchars($user['staff_id']) ?></div>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Ward Census</h1>
        </div>

        <div class="bento-grid">
            <?php foreach ($wardCensus as $ward): ?>
            <div class="bento-card">
                <h3><?= htmlspecialchars($ward['ward']) ?></h3>
                <div style="font-size: 2.5rem; color: var(--primary-purple); font-weight: bold; margin: 1rem 0;">
                    <?= $ward['patient_count'] ?>
                </div>
                <div style="font-size: 0.9rem; color: #666;">
                    Patients: <?= htmlspecialchars($ward['patients']) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
