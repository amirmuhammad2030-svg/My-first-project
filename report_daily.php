<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$date = $_GET['date'] ?? date('Y-m-d');
$classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

// Daily Attendance
$stmt_att = $pdo->prepare("SELECT class_name, 
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count,
    SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as absent_count
    FROM attendance WHERE attendance_date = :dt GROUP BY class_name");
$stmt_att->execute([':dt' => $date]);
$att_data = [];
while($row = $stmt_att->fetch()) {
    $att_data[$row['class_name']] = $row;
}

// Daily Fees Collected
$stmt_fee = $pdo->prepare("SELECT class_name, SUM(amount) as total_collected FROM fees WHERE status='Paid' AND DATE(paid_date) = :dt GROUP BY class_name");
$stmt_fee->execute([':dt' => $date]);
$fee_data = [];
while($row = $stmt_fee->fetch()) {
    $fee_data[$row['class_name']] = $row['total_collected'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Report - <?php echo $date; ?></title>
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
    <h2>Daily School Report</h2>
    <p>Date: <?php echo date('d F Y', strtotime($date)); ?></p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Class</th>
            <th>Total Present</th>
            <th>Total Absent</th>
            <th>Fees Collected (Rs)</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $grand_present = 0; $grand_absent = 0; $grand_fees = 0;
        foreach($classes as $cls): 
            $pres = $att_data[$cls]['present_count'] ?? 0;
            $abs = $att_data[$cls]['absent_count'] ?? 0;
            $fees = $fee_data[$cls] ?? 0;
            
            $grand_present += $pres;
            $grand_absent += $abs;
            $grand_fees += $fees;
        ?>
        <tr>
            <td><?php echo strtoupper($cls); ?></td>
            <td><?php echo $pres; ?></td>
            <td><?php echo $abs; ?></td>
            <td><?php echo number_format($fees, 2); ?></td>
        </tr>
        <?php endforeach; ?>
        <tr style="background-color: #f5f5f5; font-weight: bold;">
            <td style="text-align: right;">GRAND TOTAL:</td>
            <td><?php echo $grand_present; ?></td>
            <td><?php echo $grand_absent; ?></td>
            <td>Rs. <?php echo number_format($grand_fees, 2); ?></td>
        </tr>
    </tbody>
</table>
</body>
</html>
