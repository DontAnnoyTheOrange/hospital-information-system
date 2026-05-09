<?php
require_once '../includes/Auth.php';
require_once '../includes/Database.php';

Auth::requireRole('staff');
$user = Auth::getUser();

$medications = Database::fetchAll("
    SELECT m.*, p.patient_number, u.name as patient_name, p.ward
    FROM medications m
    JOIN patients p ON m.patient_id = p.id
    JOIN users u ON p.user_id = u.id
    WHERE m.end_date >= CURDATE()
    ORDER BY p.ward, u.name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medication Administration Record - Maharlika General Hospital</title>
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
            <h1>Medication Administration Record (MAR)</h1>
        </div>

        <div class="bento-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Patient #</th>
                        <th>Ward</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medications as $med): ?>
                    <tr>
                        <td><?= htmlspecialchars($med['patient_name']) ?></td>
                        <td><?= htmlspecialchars($med['patient_number']) ?></td>
                        <td><?= htmlspecialchars($med['ward']) ?></td>
                        <td><?= htmlspecialchars($med['medication_name']) ?></td>
                        <td><?= htmlspecialchars($med['dosage']) ?></td>
                        <td><?= htmlspecialchars($med['frequency']) ?></td>
                        <td><?= date('M d, Y', strtotime($med['start_date'])) ?></td>
                        <td><?= date('M d, Y', strtotime($med['end_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
