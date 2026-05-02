<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    die("Unauthorized access.");
}
require_once 'config/database.php';

$class_name = $_GET['class'] ?? '';
$student_id = $_GET['student_id'] ?? 0;

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

if (!in_array($class_name, $allowed_classes)) {
    die("Invalid class specified.");
}

$table_name = "students_" . $class_name;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Report - TMCPS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0 0 10px 0; font-size: 28px; }
        .header p { margin: 5px 0; font-size: 16px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .table th { background-color: #f5f5f5; }
        .signatures { display: flex; justify-content: space-between; margin-top: 80px; }
        .sig-box { width: 200px; text-align: center; border-top: 1px solid #333; padding-top: 10px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="margin-bottom: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Print Now</button>
</div>

<div class="header">
    <h1>Tameer-e-Millat Children Public School</h1>
    <p>Academic Excellence & Character Building</p>
    <p>Class: <?php echo strtoupper($class_name); ?></p>
</div>

<?php if ($student_id > 0): 
    // Individual Student Profile
    $stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
    $stmt->execute([':id' => $student_id]);
    $student = $stmt->fetch();
    
    if (!$student) die("Student not found.");
    
    // Fetch Marks
    $stmt_marks = $pdo->prepare("SELECT * FROM marks WHERE student_id = :id AND class_name = :cls");
    $stmt_marks->execute([':id' => $student_id, ':cls' => $class_name]);
    $marks = $stmt_marks->fetchAll();
    // Fetch Attendance Summary
    $stmt_att = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count FROM attendance WHERE student_id = :id AND class_name = :cls");
    $stmt_att->execute([':id' => $student_id, ':cls' => $class_name]);
    $att = $stmt_att->fetch();
    $total_days = $att['total'] ?: 0;
    $present_days = $att['present_count'] ?: 0;
    $absent_days = $total_days - $present_days;
    $att_pct = ($total_days > 0) ? number_format(($present_days / $total_days) * 100, 2) . '%' : 'N/A';

?>
    <div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 20px;">
        <div style="width: 120px; height: 140px; border: 1px solid #ccc; overflow: hidden; border-radius: 4px;">
            <img src="assets/uploads/students/<?php echo $student['photo'] ?: 'default.png'; ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div style="flex: 1;">
            <h2>Student Profile</h2>
            <table class="table" style="margin-bottom: 0;">
                <tr>
                    <th>Name</th><td><?php echo htmlspecialchars($student['name']); ?></td>
                    <th>Reg Number</th><td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                </tr>
                <tr>
                    <th>Father's Name</th><td><?php echo htmlspecialchars($student['father_name']); ?></td>
                    <th>Roll Number</th><td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                </tr>
                <tr>
                    <th>Date of Birth</th><td><?php echo date('d F Y', strtotime($student['dob'])); ?></td>
                    <th>Registration Date</th><td><?php echo date('d F Y', strtotime($student['created_at'])); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <h2>Attendance Record</h2>
    <table class="table">
        <tr>
            <th>Total Classes</th><td><?php echo $total_days; ?></td>
            <th>Present</th><td><?php echo $present_days; ?></td>
            <th>Absent</th><td><?php echo $absent_days; ?></td>
            <th>Attendance %</th><td><strong><?php echo $att_pct; ?></strong></td>
        </tr>
    </table>

    <h2>Academic Record</h2>
    <?php if(count($marks) > 0): 
        $grand_obtained = 0;
        $grand_total = 0;
    ?>
    <table class="table">
        <thead>
            <tr>
                <th>Exam</th>
                <th>Subject</th>
                <th>Marks Obtained</th>
                <th>Total Marks</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($marks as $m): 
                $pct = ($m['total_marks'] > 0) ? number_format(($m['marks_obtained'] / $m['total_marks']) * 100, 2) . '%' : '-';
                $grand_obtained += $m['marks_obtained'];
                $grand_total += $m['total_marks'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($m['exam_type']); ?></td>
                <td><?php echo htmlspecialchars($m['subject']); ?></td>
                <td><?php echo htmlspecialchars($m['marks_obtained']); ?></td>
                <td><?php echo htmlspecialchars($m['total_marks']); ?></td>
                <td><?php echo $pct; ?></td>
            </tr>
            <?php endforeach; ?>
            <?php 
                $grand_pct = ($grand_total > 0) ? number_format(($grand_obtained / $grand_total) * 100, 2) . '%' : '-';
            ?>
            <tr style="background-color: #f5f5f5; font-weight: bold;">
                <td colspan="2" style="text-align: right;">OVERALL TOTAL:</td>
                <td><?php echo $grand_obtained; ?></td>
                <td><?php echo $grand_total; ?></td>
                <td><?php echo $grand_pct; ?></td>
            </tr>
        </tbody>
    </table>
    <?php else: ?>
        <p>No academic records found.</p>
    <?php endif; ?>

<?php else: 
    // Class Result Sheet (or student list)
    $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
    $students = $stmt->fetchAll();
?>
    <h2>Class Student List</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Roll No</th>
                <th>Reg No</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>Mobile</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $student): ?>
            <tr>
                <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                <td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                <td><?php echo htmlspecialchars($student['name']); ?></td>
                <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                <td><?php echo htmlspecialchars($student['mobile']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<div class="signatures">
    <div class="sig-box">Class Teacher Signature</div>
    <div class="sig-box">Official Stamp</div>
    <div class="sig-box">Principal Signature</div>
</div>

</body>
</html>
