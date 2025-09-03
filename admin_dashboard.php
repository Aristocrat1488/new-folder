<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

require_once 'config/database.php';

// Fetch all form submissions
try {
    $stmt = $pdo->query("SELECT * FROM form_submissions ORDER BY created_at DESC");
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #007bff;
        }
        .submissions-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .status-new {
            background: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <p>Welcome, Admin! Here's an overview of form submissions.</p>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo count($submissions); ?></div>
            <div>Total Submissions</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count(array_filter($submissions, function($s) { return $s['country'] === 'Canada'; })); ?></div>
            <div>From Canada</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count(array_filter($submissions, function($s) { return $s['country'] === 'Australia'; })); ?></div>
            <div>From Australia</div>
        </div>
    </div>

    <div class="submissions-table">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Country</th>
                    <th>Message</th>
                    <th>Source</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $submission): ?>
                <tr>
                    <td><?php echo date('M d, Y H:i', strtotime($submission['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?></td>
                    <td>
                        <?php echo htmlspecialchars($submission['email']); ?><br>
                        <?php echo htmlspecialchars($submission['phone']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($submission['country']); ?></td>
                    <td><?php echo htmlspecialchars(substr($submission['message'], 0, 100)) . (strlen($submission['message']) > 100 ? '...' : ''); ?></td>
                    <td><?php echo htmlspecialchars($submission['source']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>