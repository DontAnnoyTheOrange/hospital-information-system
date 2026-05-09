<?php
require_once '../includes/Auth.php';
require_once '../includes/Database.php';

Auth::requireRole('staff');
$user = Auth::getUser();

$patients = Database::fetchAll("SELECT p.*, u.name FROM patients p JOIN users u ON p.user_id = u.id");
$wardCensus = Database::fetchAll("SELECT ward, COUNT(*) as count FROM patients GROUP BY ward");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Maharlika General Hospital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <h1>Staff Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($user['name']) ?></p>
        </div>

        <div class="bento-grid">
            <div class="bento-card" style="grid-column: span 2;">
                <h3>Patient Census Chart</h3>
                <div class="chart-container">
                    <canvas id="censusChart"></canvas>
                </div>
            </div>

            <div class="bento-card">
                <h3>Quick Stats</h3>
                <div style="display: grid; gap: 1rem; margin-top: 1rem;">
                    <div style="padding: 1rem; background: var(--cream); border-radius: 8px;">
                        <div style="font-size: 2rem; color: var(--primary-purple); font-weight: bold;"><?= count($patients) ?></div>
                        <div>Total Patients</div>
                    </div>
                    <div style="padding: 1rem; background: var(--cream); border-radius: 8px;">
                        <div style="font-size: 2rem; color: var(--primary-purple); font-weight: bold;"><?= count($wardCensus) ?></div>
                        <div>Active Wards</div>
                    </div>
                </div>
            </div>

            <div class="bento-card" style="grid-column: span 2;">
                <h3>Clinical Monitoring - Recent Patients</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Ward</th>
                            <th>Diagnosis</th>
                            <th>IV Fluid Level</th>
                            <th>BP</th>
                            <th>Temp</th>
                            <th>HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $monitoring = Database::fetchAll("
                            SELECT p.*, u.name, cm.iv_fluid_level, cm.blood_pressure, cm.temperature, cm.heart_rate
                            FROM patients p
                            JOIN users u ON p.user_id = u.id
                            LEFT JOIN clinical_monitoring cm ON p.id = cm.patient_id
                            ORDER BY cm.recorded_at DESC
                            LIMIT 5
                        ");
                        foreach ($monitoring as $m):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['ward']) ?></td>
                            <td><?= htmlspecialchars($m['diagnosis']) ?></td>
                            <td><?= $m['iv_fluid_level'] ?>%</td>
                            <td><?= htmlspecialchars($m['blood_pressure']) ?></td>
                            <td><?= $m['temperature'] ?>°C</td>
                            <td><?= $m['heart_rate'] ?> bpm</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('censusChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($wardCensus, 'ward')) ?>,
                datasets: [{
                    label: 'Patient Count',
                    data: <?= json_encode(array_column($wardCensus, 'count')) ?>,
                    backgroundColor: '#4a1a5c',
                    borderColor: '#2d0f3d',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
