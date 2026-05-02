<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    die("Unauthorized access.");
}
require_once 'config/database.php';

$class_name = $_GET['class'] ?? '';
$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

if (!in_array($class_name, $allowed_classes)) {
    die("Invalid class specified.");
}

$table_name = "students_" . $class_name;

try {
    $stmt = $pdo->query("SELECT roll_number, reg_number, name, father_name, mobile, created_at FROM $table_name ORDER BY roll_number ASC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $filename = "TMCPS_Students_" . strtoupper($class_name) . "_" . date('Ymd') . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');

    // Output column headings
    fputcsv($output, array('Roll Number', 'Registration Number', 'Student Name', 'Father Name', 'Mobile Number', 'Registration Date', 'Total Classes', 'Present', 'Absent', 'Total Marks', 'Obtained Marks', 'Overall %'));

    // Output data rows
    foreach ($students as $row) {
        $student_id = $row['id'];
        
        // Attendance Stats
        $stmt_att = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present_count FROM attendance WHERE student_id = :id AND class_name = :cls");
        $stmt_att->execute([':id' => $student_id, ':cls' => $class_name]);
        $att = $stmt_att->fetch(PDO::FETCH_ASSOC);
        $total_days = $att['total'] ?: 0;
        $present_days = $att['present_count'] ?: 0;
        $absent_days = $total_days - $present_days;

        // Academic Stats
        $stmt_acad = $pdo->prepare("SELECT SUM(marks_obtained) as obtained, SUM(total_marks) as total FROM marks WHERE student_id = :id AND class_name = :cls");
        $stmt_acad->execute([':id' => $student_id, ':cls' => $class_name]);
        $acad = $stmt_acad->fetch(PDO::FETCH_ASSOC);
        $total_marks = $acad['total'] ?: 0;
        $obtained_marks = $acad['obtained'] ?: 0;
        $percentage = ($total_marks > 0) ? number_format(($obtained_marks / $total_marks) * 100, 2) . '%' : 'N/A';

        fputcsv($output, array(
            $row['roll_number'], 
            $row['reg_number'], 
            $row['name'], 
            $row['father_name'], 
            $row['mobile'], 
            $row['created_at'],
            $total_days,
            $present_days,
            $absent_days,
            $total_marks,
            $obtained_marks,
            $percentage
        ));
    }

    fclose($output);
    exit;

} catch (PDOException $e) {
    die("Error exporting data: " . $e->getMessage());
}
?>
