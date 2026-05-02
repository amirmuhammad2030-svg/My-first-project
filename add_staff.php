<?php
require_once 'includes/header.php';
?>

<div class="topbar-title" style="margin-bottom: 20px;">Add New Staff Member</div>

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
    <form action="backend/staff_actions.php" method="POST">
        <input type="hidden" name="action" value="add">
        
        <div class="grid-2">
            <div class="form-group">
                <label for="name">Full Name</label>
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
                <label for="cnic">CNIC</label>
                <input type="text" id="cnic" name="cnic" class="form-control" required placeholder="XXXXX-XXXXXXX-X">
            </div>

            <div class="form-group">
                <label for="qualification">Qualification</label>
                <input type="text" id="qualification" name="qualification" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="monthly_salary">Monthly Salary (Rs.)</label>
                <input type="number" step="0.01" id="monthly_salary" name="monthly_salary" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn" style="width: auto; margin-top: 10px;">Save Staff Member</button>
        <a href="staff.php" class="btn btn-secondary" style="width: auto; margin-top: 10px;">Cancel</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
