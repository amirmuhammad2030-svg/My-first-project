<?php
require_once 'includes/header.php';

// Generate a random registration number (e.g. REG-2026-XXXX)
$auto_reg_number = "REG-" . date('Y') . "-" . rand(1000, 9999);
?>

<div class="topbar-title" style="margin-bottom: 20px;">Register New Student</div>

<?php 
if(isset($_SESSION['success'])){
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
if(isset($_SESSION['error'])){
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<div class="card-form">
    <form action="backend/student_actions.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        
        <div class="grid-2">
            <div class="form-group">
                <label for="reg_number">Registration Number</label>
                <input type="text" id="reg_number" name="reg_number" class="form-control" value="<?php echo $auto_reg_number; ?>" required readonly>
            </div>
            
            <div class="form-group">
                <label for="class_name">Class</label>
                <select id="class_name" name="class_name" class="form-control" required>
                    <option value="">Select Class</option>
                    <option value="kg">KG</option>
                    <option value="class1">Class 1</option>
                    <option value="class2">Class 2</option>
                    <option value="class3">Class 3</option>
                    <option value="class4">Class 4</option>
                    <option value="class5">Class 5</option>
                    <option value="class6">Class 6</option>
                    <option value="class7">Class 7</option>
                    <option value="class8">Class 8</option>
                    <option value="class9">Class 9</option>
                    <option value="class10">Class 10</option>
                </select>
            </div>

            <div class="form-group">
                <label for="roll_number">Roll Number</label>
                <input type="number" id="roll_number" name="roll_number" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="name">Student Name</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="father_name">Father's Name</label>
                <input type="text" id="father_name" name="father_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="photo">Student Photo (Optional)</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                <small style="color: var(--text-muted);">Recommended: Square image, max 2MB.</small>
            </div>
        </div>

        <button type="submit" class="btn" style="width: auto; margin-top: 10px;">Register Student</button>
        <a href="students.php" class="btn btn-secondary" style="width: auto; margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
