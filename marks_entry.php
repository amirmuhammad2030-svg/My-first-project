<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
$selected_class = $_GET['class'] ?? 'kg';
$exam_type = $_GET['exam_type'] ?? 'Monthly';
$subject = $_GET['subject'] ?? '';
$exam_date = $_GET['exam_date'] ?? date('Y-m-d');
$total_marks_val = $_GET['total_marks'] ?? 100;

if (!in_array($selected_class, $allowed_classes)) {
    $selected_class = 'kg';
}

$table_name = "students_" . $selected_class;
$students = [];
$marks_records = [];

if (!empty($subject)) {
    try {
        $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
        $students = $stmt->fetchAll();

        $stmt_marks = $pdo->prepare("SELECT student_id, marks_obtained, total_marks FROM marks WHERE class_name = :cls AND exam_type = :exam AND subject = :sub");
        $stmt_marks->execute([
            ':cls' => $selected_class,
            ':exam' => $exam_type,
            ':sub' => $subject
        ]);
        while ($row = $stmt_marks->fetch()) {
            $marks_records[$row['student_id']] = [
                'obtained' => $row['marks_obtained'],
                'total' => $row['total_marks']
            ];
        }
    } catch (PDOException $e) {
        $error = "Error fetching data: " . $e->getMessage();
    }
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Enter Marks</div>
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
    <form method="GET" action="marks_entry.php">
        <div class="grid-2">
            <div class="form-group">
                <label>Select Class</label>
                <select name="class" class="form-control">
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>" <?php echo $selected_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Exam Type</label>
                <select name="exam_type" class="form-control">
                    <option value="Monthly" <?php echo $exam_type == 'Monthly' ? 'selected' : ''; ?>>Monthly Test</option>
                    <option value="Mid-Term" <?php echo $exam_type == 'Mid-Term' ? 'selected' : ''; ?>>Mid-Term Exam</option>
                    <option value="Final" <?php echo $exam_type == 'Final' ? 'selected' : ''; ?>>Final Term Exam</option>
                </select>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" value="<?php echo htmlspecialchars($subject); ?>" placeholder="e.g. English" required>
            </div>
            <div class="form-group">
                <label>Total Marks (Default)</label>
                <input type="number" step="0.01" name="total_marks" class="form-control" value="<?php echo htmlspecialchars($total_marks_val); ?>" required>
            </div>
            <div class="form-group">
                <label>Exam Date</label>
                <input type="date" name="exam_date" class="form-control" value="<?php echo htmlspecialchars($exam_date); ?>" required>
            </div>
        </div>
        <button type="submit" class="btn" style="width: auto;">Load Students</button>
    </form>
</div>

<?php if (!empty($subject)): ?>
    <?php if(count($students) > 0): ?>
    <form action="backend/marks_actions.php" method="POST">
        <input type="hidden" name="class_name" value="<?php echo htmlspecialchars($selected_class); ?>">
        <input type="hidden" name="exam_type" value="<?php echo htmlspecialchars($exam_type); ?>">
        <input type="hidden" name="subject" value="<?php echo htmlspecialchars($subject); ?>">
        <input type="hidden" name="exam_date" value="<?php echo htmlspecialchars($exam_date); ?>">

        <div class="data-table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Marks Obtained</th>
                        <th>Total Marks</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): 
                        $obt = isset($marks_records[$student['id']]) ? $marks_records[$student['id']]['obtained'] : '';
                        $tot = isset($marks_records[$student['id']]) ? $marks_records[$student['id']]['total'] : $total_marks_val;
                        $pct = ($tot > 0 && $obt !== '') ? number_format(($obt / $tot) * 100, 2) . '%' : '-';
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td>
                                <input type="number" step="0.01" name="marks[<?php echo $student['id']; ?>][obtained]" class="form-control" value="<?php echo $obt; ?>" style="width: 100px;">
                            </td>
                            <td>
                                <input type="number" step="0.01" name="marks[<?php echo $student['id']; ?>][total]" class="form-control" value="<?php echo $tot; ?>" style="width: 100px;" required>
                            </td>
                            <td><span class="badge badge-success"><?php echo $pct; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <button type="submit" class="btn" style="margin-top: 20px; width: 200px;">Save Marks</button>
    </form>
    <?php else: ?>
        <div class="alert alert-warning">No students found in this class.</div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
