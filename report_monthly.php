<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$month_input = $_GET['month'] ?? date('Y-m');
$dateObj = DateTime::createFromFormat('!Y-m', $month_input);
if (!$dateObj) $dateObj = new DateTime();
$monthName = $dateObj->format('F Y');

$classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

// Monthly Fees Collected
$stmt_fee = $pdo->prepare("SELECT class_name, SUM(amount) as total_collected FROM fees WHERE status='Paid' AND fee_month = :mth GROUP BY class_name");
$stmt_fee->execute([':mth' => $monthName]);
$fee_data = [];
while($row = $stmt_fee->fetch()) {
    $fee_data[$row['class_name']] = $row['total_collected'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Report - <?php echo $monthName; ?></title>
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
    <h2>Monthly School Report</h2>
    <p>Month: <?php echo $monthName; ?></p>
    <div class="no-print" style="margin-top: 10px;">
        <a href="report_financial.php?month=<?php echo $month_input; ?>" style="color: #4f46e5; text-decoration: none; font-size: 14px; font-weight: 600;">View Detailed Financial Breakdown <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Class</th>
            <th>Monthly Fees Collected (Rs)</th>
            <th>Students Registered</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $grand_fees = 0; $grand_students = 0;
        foreach($classes as $cls): 
            $fees = $fee_data[$cls] ?? 0;
            $grand_fees += $fees;
            
            $table_name = "students_" . $cls;
            $stmt_st = $pdo->query("SELECT COUNT(*) FROM $table_name");
            $st_count = $stmt_st->fetchColumn();
            $grand_students += $st_count;
        ?>
        <tr>
            <td><?php echo strtoupper($cls); ?></td>
            <td><?php echo number_format($fees, 2); ?></td>
            <td><?php echo $st_count; ?></td>
        </tr>
        <?php endforeach; ?>
        <tr style="background-color: #f5f5f5; font-weight: bold;">
            <td style="text-align: right;">GRAND TOTAL:</td>
            <td>Rs. <?php echo number_format($grand_fees, 2); ?></td>
            <td><?php echo $grand_students; ?></td>
        </tr>
    </tbody>
</table>
</body>
</html>
