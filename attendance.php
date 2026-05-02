<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
$selected_class = $_GET['class'] ?? 'kg';
$selected_date = $_GET['date'] ?? date('Y-m-d');

if (!in_array($selected_class, $allowed_classes)) {
    $selected_class = 'kg';
}

$table_name = "students_" . $selected_class;
$students = [];
$attendance_records = [];

try {
    // Fetch students
    $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
    $students = $stmt->fetchAll();

    // Fetch existing attendance for the selected date
    $stmt_att = $pdo->prepare("SELECT student_id, status FROM attendance WHERE class_name = :class_name AND attendance_date = :att_date");
    $stmt_att->execute([':class_name' => $selected_class, ':att_date' => $selected_date]);
    while ($row = $stmt_att->fetch()) {
        $attendance_records[$row['student_id']] = $row['status'];
    }

} catch (PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Mark Attendance</div>
</div>

<?php 
if(isset($_SESSION['success'])){
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if(isset($_SESSION['error'])){
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
if(isset($error)){
    echo '<div class="alert alert-danger">' . $error . '</div>';
}
?>

<div class="card-form" style="max-width: 100%; margin-bottom: 20px;">
    <form method="GET" action="attendance.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="class">Select Class</label>
            <select name="class" id="class" class="form-control" style="width: 200px;">
                <?php foreach ($allowed_classes as $cls): ?>
                    <option value="<?php echo $cls; ?>" <?php echo $selected_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="date">Date</label>
            <input type="date" name="date" id="date" class="form-control" value="<?php echo htmlspecialchars($selected_date); ?>" max="<?php echo date('Y-m-d'); ?>">
        </div>
        <button type="submit" class="btn" style="width: auto;">Load Students</button>
    </form>
</div>

<?php if(count($students) > 0): ?>
<form action="backend/attendance_actions.php" method="POST">
    <input type="hidden" name="class_name" value="<?php echo htmlspecialchars($selected_class); ?>">
    <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($selected_date); ?>">
    
    <div class="data-table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Attendance Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): 
                    $status = $attendance_records[$student['id']] ?? 'Present'; // Default to Present
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td>
                            <label style="margin-right: 15px; cursor: pointer;">
                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Present" <?php echo $status == 'Present' ? 'checked' : ''; ?>>
                                <span style="color: var(--success-color); font-weight: 600;">✔ Present</span>
                            </label>
                            <label style="cursor: pointer;">
                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Absent" <?php echo $status == 'Absent' ? 'checked' : ''; ?>>
                                <span style="color: var(--danger-color); font-weight: 600;">❌ Absent</span>
                            </label>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <button type="submit" class="btn" style="margin-top: 20px; width: 200px;">Save Attendance</button>
</form>
<?php else: ?>
    <div class="alert alert-warning">No students found in this class.</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
