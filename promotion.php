<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];

$from_class = $_GET['from_class'] ?? '';
$to_class = $_GET['to_class'] ?? '';

$students = [];
if (in_array($from_class, $allowed_classes)) {
    $table_name = "students_" . $from_class;
    try {
        $stmt = $pdo->query("SELECT * FROM $table_name ORDER BY roll_number ASC");
        $students = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = "Error fetching students: " . $e->getMessage();
    }
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div class="topbar-title">Student Promotion (End of Year)</div>
</div>

<p style="color: var(--text-muted); margin-bottom: 20px;">
    Use this tool at the end of the academic year to promote students from their current class to the next class.
</p>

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
    <form method="GET" action="promotion.php" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Promote FROM Class</label>
            <select name="from_class" class="form-control" style="width: 200px;" required>
                <option value="">-- Select Class --</option>
                <?php foreach ($allowed_classes as $cls): ?>
                    <option value="<?php echo $cls; ?>" <?php echo $from_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <label>Promote TO Class</label>
            <select name="to_class" class="form-control" style="width: 200px;" required>
                <option value="">-- Select Class --</option>
                <option value="graduate">GRADUATE / ALUMNI</option>
                <?php foreach ($allowed_classes as $cls): ?>
                    <option value="<?php echo $cls; ?>" <?php echo $to_class == $cls ? 'selected' : ''; ?>><?php echo strtoupper($cls); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn" style="width: auto;">Load Students</button>
    </form>
</div>

<?php if ($from_class && $to_class): ?>
<div class="data-table-container">
    <form method="POST" action="backend/promote_actions.php" onsubmit="return confirm('Are you sure you want to promote the selected students? This will permanently move their records to the new class.');">
        <input type="hidden" name="from_class" value="<?php echo htmlspecialchars($from_class); ?>">
        <input type="hidden" name="to_class" value="<?php echo htmlspecialchars($to_class); ?>">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3>Select Students to Promote</h3>
            <button type="submit" class="btn btn-success" style="width: auto; background-color: var(--success-color);"><i class="fas fa-level-up-alt"></i> Promote Selected</button>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">
                        <input type="checkbox" id="selectAll" onclick="toggleCheckboxes(this)" checked>
                    </th>
                    <th>Roll No</th>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Marks Overview</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): 
                        // Quick marks calculation to help admin decide
                        $stmt_acad = $pdo->prepare("SELECT SUM(marks_obtained) as obtained, SUM(total_marks) as total FROM marks WHERE student_id = :id AND class_name = :cls");
                        $stmt_acad->execute([':id' => $student['id'], ':cls' => $from_class]);
                        $acad = $stmt_acad->fetch(PDO::FETCH_ASSOC);
                        $total_marks = $acad['total'] ?: 0;
                        $obtained_marks = $acad['obtained'] ?: 0;
                        $percentage = ($total_marks > 0) ? number_format(($obtained_marks / $total_marks) * 100, 2) . '%' : 'N/A';
                    ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="student_ids[]" value="<?php echo $student['id']; ?>" class="student-checkbox" checked>
                            </td>
                            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['reg_number']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                            <td><strong><?php echo $percentage; ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No students found in <?php echo strtoupper($from_class); ?>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </form>
</div>

<script>
function toggleCheckboxes(source) {
    checkboxes = document.getElementsByClassName('student-checkbox');
    for(var i=0, n=checkboxes.length; i<n; i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
