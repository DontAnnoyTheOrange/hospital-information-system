<?php
require_once '../includes/Auth.php';
require_once '../includes/Database.php';

Auth::requireRole('staff');
$user = Auth::getUser();

$patients = Database::fetchAll("
    SELECT p.*, u.name 
    FROM patients p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.admission_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Directory - Maharlika General Hospital</title>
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
            <h1>Patient Directory</h1>
        </div>

        <div class="bento-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Patient Number</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Blood Type</th>
                        <th>Ward</th>
                        <th>Admission Date</th>
                        <th>Diagnosis</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['patient_number']) ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= $p['age'] ?></td>
                        <td><?= htmlspecialchars($p['gender']) ?></td>
                        <td><?= htmlspecialchars($p['blood_type']) ?></td>
                        <td><?= htmlspecialchars($p['ward']) ?></td>
                        <td><?= date('M d, Y', strtotime($p['admission_date'])) ?></td>
                        <td><?= htmlspecialchars($p['diagnosis']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
