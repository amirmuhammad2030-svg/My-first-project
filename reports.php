<?php
require_once 'includes/header.php';

$allowed_classes = ['kg', 'class1', 'class2', 'class3', 'class4', 'class5', 'class6', 'class7', 'class8', 'class9', 'class10'];
?>

<div class="topbar-title" style="margin-bottom: 20px;">Reports & Export</div>

<div class="dashboard-grid">
    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Export Class Data</h3>
        <form action="export.php" method="GET">
            <div class="form-group">
                <select name="class" class="form-control" required>
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>"><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn"><i class="fas fa-file-excel"></i> Export All Details</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Print Class Profiles</h3>
        <form action="print_report.php" method="GET" target="_blank">
            <div class="form-group">
                <select name="class" class="form-control" required>
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>"><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary"><i class="fas fa-print"></i> Print Profiles</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Print Class Attendance</h3>
        <form action="print_attendance.php" method="GET" target="_blank">
            <div class="form-group">
                <select name="class" class="form-control" required>
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>"><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn" style="background-color: var(--secondary-color);"><i class="fas fa-calendar-check"></i> Print Attendance</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Print Class Academics</h3>
        <form action="print_academic.php" method="GET" target="_blank">
            <div class="form-group">
                <select name="class" class="form-control" required>
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>"><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn" style="background-color: #8b5cf6;"><i class="fas fa-book"></i> Print Academic</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Print Class Fees</h3>
        <form action="print_fees.php" method="GET" target="_blank">
            <div class="form-group">
                <select name="class" class="form-control" required>
                    <?php foreach ($allowed_classes as $cls): ?>
                        <option value="<?php echo $cls; ?>"><?php echo strtoupper($cls); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-top: 10px;">
                <input type="month" name="fee_month" class="form-control" value="<?php echo date('Y-m'); ?>" required>
            </div>
            <button type="submit" class="btn" style="background-color: #f59e0b;"><i class="fas fa-wallet"></i> Print Fees</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px; color: var(--primary-color);">Overall Daily Report</h3>
        <p style="margin-bottom: 10px; font-size: 14px; color: var(--text-muted);">Print a complete daily summary of school attendance and fees collection.</p>
        <form action="report_daily.php" method="GET" target="_blank">
            <div class="form-group">
                <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-calendar-day"></i> Print Daily Report</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px; color: var(--primary-color);">Overall Monthly Report</h3>
        <p style="margin-bottom: 10px; font-size: 14px; color: var(--text-muted);">Print a complete monthly summary of school fees and admissions.</p>
        <form action="report_monthly.php" method="GET" target="_blank">
            <div class="form-group">
                <input type="month" name="month" class="form-control" value="<?php echo date('Y-m'); ?>" required>
            </div>
            <button type="submit" class="btn" style="background-color: #8b5cf6;"><i class="fas fa-calendar-alt"></i> Print Monthly Report</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px; color: #10b981;">Financial Health Report</h3>
        <p style="margin-bottom: 10px; font-size: 14px; color: var(--text-muted);">View a detailed breakdown of income vs expenses and net profit for any month.</p>
        <form action="report_financial.php" method="GET" target="_blank">
            <div class="form-group">
                <input type="month" name="month" class="form-control" value="<?php echo date('Y-m'); ?>" required>
            </div>
            <button type="submit" class="btn" style="background-color: #10b981;"><i class="fas fa-file-invoice-dollar"></i> Print Financial Report</button>
        </form>
    </div>

    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Print Staff Records</h3>
        <p style="margin-bottom: 15px; font-size: 14px; color: var(--text-muted);">View all teachers and staff members details, including salary status.</p>
        <a href="print_staff.php" target="_blank" class="btn btn-secondary"><i class="fas fa-users"></i> Print Staff Report</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
