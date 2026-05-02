<?php
require_once 'includes/header.php';
?>

<div class="topbar-title" style="margin-bottom: 20px;">Academic Management</div>

<div class="dashboard-grid">
    <a href="marks_entry.php" style="text-decoration: none;">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fas fa-edit"></i>
            </div>
            <div class="stat-info">
                <h3>Enter Marks</h3>
                <p>Add marks for students</p>
            </div>
        </div>
    </a>
    
    <a href="reports.php" style="text-decoration: none;">
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-info">
                <h3>Result Reports</h3>
                <p>View & Print results</p>
            </div>
        </div>
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>
