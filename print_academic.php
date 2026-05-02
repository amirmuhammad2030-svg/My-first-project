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
    <title>Academic Report - TMCPS</title>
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
    <h2>Class Academic Report</h2>
    <p>Class: <?php echo strtoupper($class_name); ?></p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Total Marks (All Subjects)</th>
            <th>Obtained Marks</th>
            <th>Overall %</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($students as $student): 
            $stmt_acad = $pdo->prepare("SELECT SUM(marks_obtained) as obtained, SUM(total_marks) as total FROM marks WHERE student_id = :id AND class_name = :cls");
            $stmt_acad->execute([':id' => $student['id'], ':cls' => $class_name]);
            $acad = $stmt_acad->fetch();
            $total = $acad['total'] ?: 0;
            $obtained = $acad['obtained'] ?: 0;
            $pct = ($total > 0) ? number_format(($obtained / $total) * 100, 2) . '%' : 'N/A';
        ?>
        <tr>
            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo $total; ?></td>
            <td><?php echo $obtained; ?></td>
            <td><strong><?php echo $pct; ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
