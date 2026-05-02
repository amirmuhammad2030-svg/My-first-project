<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$class_name = $_GET['class'] ?? '';
$fee_month = $_GET['fee_month'] ?? date('Y-m');

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
if (!in_array($class_name, $allowed_classes)) die("Invalid class specified.");

$dateObj = DateTime::createFromFormat('!Y-m', $fee_month);
if (!$dateObj) $dateObj = new DateTime();
$monthName = $dateObj->format('F Y');

$table_name = "students_" . $class_name;
$stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
$students = $stmt->fetchAll();

$fee_records = [];
$stmt_fees = $pdo->prepare("SELECT student_id, amount, status, paid_date FROM fees WHERE class_name = :cls AND fee_month = :mth");
$stmt_fees->execute([':cls' => $class_name, ':mth' => $monthName]);
while ($row = $stmt_fees->fetch()) {
    $fee_records[$row['student_id']] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fees Report - TMCPS</title>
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
    <h2>Class Fees Report</h2>
    <p>Class: <?php echo strtoupper($class_name); ?> | Month: <?php echo $monthName; ?></p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Registration Date</th>
            <th>Amount Paid (Rs)</th>
            <th>Status</th>
            <th>Submission Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($students as $student): 
            $is_paid = isset($fee_records[$student['id']]) && $fee_records[$student['id']]['status'] == 'Paid';
            $amount = $is_paid ? $fee_records[$student['id']]['amount'] : '-';
            $submit_date = $is_paid ? date('d M Y', strtotime($fee_records[$student['id']]['paid_date'])) : '-';
        ?>
        <tr>
            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo date('d M Y', strtotime($student['created_at'])); ?></td>
            <td><?php echo $amount; ?></td>
            <td><?php echo $is_paid ? '<strong>Paid</strong>' : 'Pending'; ?></td>
            <td><?php echo $submit_date; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
