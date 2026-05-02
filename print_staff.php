<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$current_month = date('F Y');
$stmt = $pdo->query("
    SELECT s.*, 
           (SELECT status FROM salary WHERE staff_id = s.id AND salary_month = '$current_month' LIMIT 1) as salary_status,
           (SELECT paid_date FROM salary WHERE staff_id = s.id AND salary_month = '$current_month' LIMIT 1) as paid_date
    FROM staff s ORDER BY s.name ASC
");
$staff_members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Report - TMCPS</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .table th { background-color: #f5f5f5; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
<div class="no-print" style="margin-bottom: 20px;"><button onclick="window.print()">Print Now</button></div>

<div class="header">
    <h1>Tameer-e-Millat Children Public School</h1>
    <h2>Staff Members Report</h2>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Father's Name</th>
            <th>Mobile</th>
            <th>Entry Date</th>
            <th>Monthly Salary</th>
            <th>Status (<?php echo date('M Y'); ?>)</th>
            <th>Paid Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($staff_members as $staff): ?>
        <tr>
            <td><?php echo htmlspecialchars($staff['id']); ?></td>
            <td><?php echo htmlspecialchars($staff['name']); ?></td>
            <td><?php echo htmlspecialchars($staff['father_name']); ?></td>
            <td><?php echo htmlspecialchars($staff['mobile']); ?></td>
            <td><?php echo date('d M Y', strtotime($staff['created_at'])); ?></td>
            <td>Rs. <?php echo number_format($staff['monthly_salary'], 2); ?></td>
            <td>
                <?php echo ($staff['salary_status'] == 'Paid') ? '<strong>Paid</strong>' : 'Pending'; ?>
            </td>
            <td><?php echo $staff['paid_date'] ? date('d M Y', strtotime($staff['paid_date'])) : '-'; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
