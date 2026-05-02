<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$class_name = $_GET['class'] ?? '';
$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

if (!in_array($class_name, $allowed_classes)) die("Invalid class specified.");

$table_name = "students_" . $class_name;
$stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report - TMCPS</title>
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
    <h2>Class Attendance Report</h2>
    <p>Class: <?php echo strtoupper($class_name); ?></p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Total Classes</th>
            <th>Present</th>
            <th>Absent</th>
            <th>Attendance %</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($students as $student): 
            $stmt_att = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count FROM attendance WHERE student_id = :id AND class_name = :cls");
            $stmt_att->execute([':id' => $student['id'], ':cls' => $class_name]);
            $att = $stmt_att->fetch();
            $total = $att['total'] ?: 0;
            $present = $att['present_count'] ?: 0;
            $absent = $total - $present;
            $pct = ($total > 0) ? number_format(($present / $total) * 100, 2) . '%' : 'N/A';
        ?>
        <tr>
            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo $total; ?></td>
            <td><?php echo $present; ?></td>
            <td><?php echo $absent; ?></td>
            <td><?php echo $pct; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
