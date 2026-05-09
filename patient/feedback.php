<?php
require_once '../includes/Auth.php';

Auth::requireRole('patient');
$user = Auth::getUser();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = 'Thank you for your feedback! We appreciate your input.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Maharlika General Hospital</title>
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
            <h1>Feedback</h1>
            <p>We value your opinion. Please share your experience with us.</p>
        </div>

        <div class="bento-card" style="max-width: 800px;">
            <?php if ($success): ?>
                <div style="background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem;">
                        <option>Medical Care</option>
                        <option>Nursing Staff</option>
                        <option>Facilities</option>
                        <option>Billing</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Rating</label>
                    <select name="rating" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem;">
                        <option>⭐⭐⭐⭐⭐ Excellent</option>
                        <option>⭐⭐⭐⭐ Good</option>
                        <option>⭐⭐⭐ Average</option>
                        <option>⭐⭐ Poor</option>
                        <option>⭐ Very Poor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Comments</label>
                    <textarea name="comments" rows="6" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem; font-family: inherit;" placeholder="Share your experience..."></textarea>
                </div>

                <button type="submit" class="btn">Submit Feedback</button>
            </form>
        </div>
    </div>
</body>
</html>
