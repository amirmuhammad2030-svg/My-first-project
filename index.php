<?php
require_once 'includes/header.php';

// Fetch summary data
try {
    // Total Students across all classes
    $total_students = 0;
    $classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
    foreach ($classes as $class) {
        $stmt = $pdo->query("SELECT COUNT(*) FROM students_$class");
        $total_students += $stmt->fetchColumn();
    }

    // Total Staff
    $stmt = $pdo->query("SELECT COUNT(*) FROM staff");
    $total_staff = $stmt->fetchColumn();

    // Today's Attendance overview (Total present today)
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = :today AND status = 'Present'");
    $stmt->execute(['today' => $today]);
    $present_today = $stmt->fetchColumn();

    // Total Fee Collection for current month
    $current_month = date('F Y'); // e.g., 'May 2026'
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM fees WHERE fee_month = :month AND status = 'Paid'");
    $stmt->execute(['month' => $current_month]);
    $fee_collected = $stmt->fetchColumn() ?: 0;

    // Total Expenses for current month
    $stmt_exp = $pdo->query("SELECT SUM(amount) FROM expenses WHERE MONTH(expense_date) = MONTH(CURDATE()) AND YEAR(expense_date) = YEAR(CURDATE())");
    $total_expenses = $stmt_exp->fetchColumn() ?: 0;

    // Total Salaries paid for current month
    $stmt_sal = $pdo->prepare("SELECT SUM(amount) FROM salary WHERE salary_month = :month AND status = 'Paid'");
    $stmt_sal->execute(['month' => $current_month]);
    $total_salaries = $stmt_sal->fetchColumn() ?: 0;

    $net_balance = $fee_collected - $total_expenses - $total_salaries;

    // Notices Fetch
    $stmt_notices = $pdo->query("SELECT * FROM notices ORDER BY date_posted DESC LIMIT 5");
    $notices = $stmt_notices->fetchAll();

    // Staff Salary Notification Logic
    $salary_month = date('F Y');
    $stmt_salary_due = $pdo->query("
        SELECT id, name, created_at FROM staff 
        WHERE id NOT IN (
            SELECT staff_id FROM salary WHERE salary_month = '$salary_month'
        ) AND DATEDIFF(CURDATE(), created_at) >= 30
    ");
    $salary_due_staff = $stmt_salary_due->fetchAll();

    // Fetch class-wise collection stats for visualization
    $class_stats = [];
    foreach ($classes as $class) {
        // Total expected (rough estimate: count students * fee structure)
        $stmt_st = $pdo->query("SELECT COUNT(*) FROM students_$class");
        $st_count = $stmt_st->fetchColumn();
        
        $stmt_fee_struct = $pdo->prepare("SELECT monthly_fee FROM fee_structure WHERE class_name = :cls");
        $stmt_fee_struct->execute(['cls' => $class]);
        $monthly_fee = $stmt_fee_struct->fetchColumn() ?: 0;
        
        $expected = $st_count * $monthly_fee;
        
        // Actually collected for this month
        $stmt_coll = $pdo->prepare("SELECT SUM(amount) FROM fees WHERE class_name = :cls AND fee_month = :month AND status = 'Paid'");
        $stmt_coll->execute(['cls' => $class, 'month' => $current_month]);
        $collected = $stmt_coll->fetchColumn() ?: 0;
        
        $percent = ($expected > 0) ? min(100, round(($collected / $expected) * 100)) : 0;
        
        $class_stats[$class] = [
            'name' => strtoupper($class),
            'percent' => $percent,
            'collected' => $collected,
            'expected' => $expected
        ];
    }

} catch (PDOException $e) {
    // Fallback if table doesn't exist or query fails
    $total_students = $total_staff = $present_today = $fee_collected = 0;
    $class_stats = [];
}
?>

<style>
    .welcome-text {
        animation: slideInRight 0.8s ease-out;
    }
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div class="welcome-text" style="margin-bottom: 25px;">
    <h2 style="color: var(--sidebar-bg); font-weight: 700;">Welcome back, Administrator!</h2>
    <p style="color: var(--text-muted); font-size: 14px;"><i class="far fa-calendar-alt"></i> Today is <?php echo date('l, d F Y'); ?></p>
</div>

<!-- Row 1: Key Metrics (4 Equal Parts) -->
<div class="dashboard-grid metric-row">
    <div class="stat-card">
        <div class="stat-icon icon-blue"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 16px;"><?php echo number_format($total_students); ?></h3>
            <p style="font-size: 11px;">Students</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-green"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 16px;"><?php echo number_format($total_staff); ?></h3>
            <p style="font-size: 11px;">Staff</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-purple"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 16px;"><?php echo number_format($present_today); ?></h3>
            <p style="font-size: 11px;">Attendance</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-orange"><i class="fas fa-wallet"></i></div>
        <div class="stat-info">
            <h3 style="font-size: 16px;">Rs. <?php echo number_format($fee_collected); ?></h3>
            <p style="font-size: 11px;">Revenue</p>
        </div>
    </div>
</div>

<!-- Row 2: Operation & Info (4 Equal Parts) -->
<div class="dashboard-grid operation-row">
    <!-- Part 1: Quick Actions -->
    <div class="stat-card glass-card" style="display: block; min-height: 140px;">
        <h3 style="margin-bottom: 12px; color: var(--primary-color); font-size: 13px; text-align: center;"><i class="fas fa-bolt"></i> Quick Actions</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
            <a href="add_student.php" class="btn" style="font-size: 9px; padding: 8px;"><i class="fas fa-plus"></i> Student</a>
            <a href="attendance.php" class="btn" style="font-size: 9px; padding: 8px; background: var(--secondary-color);"><i class="fas fa-check"></i> Attend</a>
            <a href="fees.php" class="btn" style="font-size: 9px; padding: 8px; background: var(--warning-color);"><i class="fas fa-lira-sign"></i> Fees</a>
            <a href="expenses.php" class="btn" style="font-size: 9px; padding: 8px; background: var(--danger-color);"><i class="fas fa-file-invoice"></i> Exp</a>
        </div>
    </div>

    <!-- Part 2: Collection Progress -->
    <div class="stat-card" style="display: block; min-height: 140px;">
        <h3 style="margin-bottom: 12px; color: var(--primary-color); font-size: 13px; text-align: center;"><i class="fas fa-chart-line"></i> Progress</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
            <?php 
            $count = 0;
            foreach ($class_stats as $class => $data): 
                if ($count >= 4) break;
                $count++;
            ?>
            <div style="font-size: 8px; margin-bottom: 6px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="font-weight: 600;"><?php echo $data['name']; ?></span>
                    <span><?php echo $data['percent']; ?>%</span>
                </div>
                <div style="height: 3px; background: #eee; border-radius: 2px; overflow: hidden;">
                    <div style="width: <?php echo $data['percent']; ?>%; height: 100%; background: var(--primary-color);"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Part 3: Staff Salary Alerts -->
    <div class="stat-card" style="display: block; min-height: 140px; border-top: 3px solid var(--danger-color);">
        <h3 style="margin-bottom: 12px; color: var(--danger-color); font-size: 13px; text-align: center;"><i class="fas fa-bell"></i> Salary Due</h3>
        <div style="max-height: 80px; overflow-y: auto; font-size: 10px;">
            <?php if(count($salary_due_staff) > 0): ?>
                <?php foreach(array_slice($salary_due_staff, 0, 3) as $st): ?>
                    <div style="padding: 5px; background: #fef2f2; border-radius: 4px; margin-bottom: 4px;"><?php echo htmlspecialchars($st['name']); ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #9ca3af; text-align: center; margin-top: 20px;">All Settled</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Part 4: Notice Board -->
    <div class="stat-card" style="display: block; min-height: 140px; border-top: 3px solid var(--warning-color);">
        <h3 style="margin-bottom: 12px; color: var(--warning-color); font-size: 13px; text-align: center;"><i class="fas fa-bullhorn"></i> Notices</h3>
        <?php if(count($notices) > 0): ?>
            <div style="background: #fffbeb; padding: 8px; border-radius: 6px; border: 1px solid #fef3c7;">
                <strong style="font-size: 11px; color: #92400e; display: block;"><?php echo htmlspecialchars($notices[0]['title']); ?></strong>
                <p style="font-size: 9px; color: #b45309; margin: 3px 0 0;"><?php echo date('d M', strtotime($notices[0]['date_posted'])); ?></p>
            </div>
        <?php else: ?>
            <p style="color: #9ca3af; text-align: center; margin-top: 20px; font-size: 11px;">No Notices</p>
        <?php endif; ?>
    </div>
</div>

<!-- Compact Bottom Bar -->
<div style="margin-top: 15px; background: #1e1b4b; color: #fff; padding: 10px 20px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; font-size: 12px;">
    <span><i class="fas fa-wallet"></i> Net Monthly Balance: <strong>Rs. <?php echo number_format($net_balance); ?></strong></span>
    <a href="reports.php" style="color: #a5b4fc; text-decoration: none; font-weight: 600;">Full Financial Intelligence Report <i class="fas fa-chevron-right"></i></a>
</div>

<?php require_once 'includes/footer.php'; ?>
