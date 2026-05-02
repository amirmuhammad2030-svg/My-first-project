<?php
session_start();
if (!isset($_SESSION["admin_id"])) die("Unauthorized access.");
require_once 'config/database.php';

$month_input = $_GET['month'] ?? date('Y-m');
$dateObj = DateTime::createFromFormat('!Y-m', $month_input);
if (!$dateObj) $dateObj = new DateTime();
$monthName = $dateObj->format('F Y');
$monthNum = $dateObj->format('m');
$yearNum = $dateObj->format('Y');

try {
    // 1. Income: Monthly Fees Collected
    $stmt_fee = $pdo->prepare("SELECT SUM(amount) FROM fees WHERE status='Paid' AND fee_month = :mth");
    $stmt_fee->execute([':mth' => $monthName]);
    $total_income = $stmt_fee->fetchColumn() ?: 0;

    // 2. Expense: General School Expenses
    $stmt_exp = $pdo->prepare("SELECT SUM(amount) FROM expenses WHERE MONTH(expense_date) = :mth AND YEAR(expense_date) = :yr");
    $stmt_exp->execute([':mth' => $monthNum, ':yr' => $yearNum]);
    $total_gen_expenses = $stmt_exp->fetchColumn() ?: 0;

    // 3. Expense: Staff Salaries Paid
    $stmt_sal = $pdo->prepare("SELECT SUM(amount) FROM salary WHERE status='Paid' AND salary_month = :mth");
    $stmt_sal->execute([':mth' => $monthName]);
    $total_salaries = $stmt_sal->fetchColumn() ?: 0;

    $total_expenses = $total_gen_expenses + $total_salaries;
    $net_balance = $total_income - $total_expenses;

    // Fetch detailed breakdown for expenses
    $stmt_exp_det = $pdo->prepare("SELECT * FROM expenses WHERE MONTH(expense_date) = :mth AND YEAR(expense_date) = :yr ORDER BY expense_date ASC");
    $stmt_exp_det->execute([':mth' => $monthNum, ':yr' => $yearNum]);
    $expense_details = $stmt_exp_det->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Report - <?php echo $monthName; ?></title>
    <style>
        body { font-family: 'Inter', Arial, sans-serif; padding: 20px; color: #1f2937; background-color: #f3f4f6; line-height: 1.5; }
        .report-container { 
            max-width: 1100px; 
            margin: 0 auto; 
            background: #fff; 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); 
            border: 1px solid rgba(255, 255, 255, 0.3);
            min-height: calc(100vh - 40px);
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .header { 
            text-align: center; 
            border-bottom: 1px solid #e5e7eb; 
            padding-bottom: 30px; 
            margin-bottom: 40px; 
            position: relative;
        }
        .header h1 { color: #1e1b4b; margin: 0; font-size: 32px; font-weight: 800; letter-spacing: -0.5px; }
        .header p { color: #6b7280; margin: 8px 0 0; font-size: 16px; font-weight: 500; }
        
        .summary-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 25px; 
            margin-bottom: 40px; 
        }
        .summary-card { 
            padding: 25px; 
            border-radius: 16px; 
            border: 1px solid rgba(0,0,0,0.05); 
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .summary-card:hover { transform: translateY(-5px); }
        .summary-card i { font-size: 40px; opacity: 0.8; }
        .summary-card div h4 { margin: 0; font-size: 13px; color: #6b7280; text-transform: uppercase; font-weight: 600; }
        .summary-card div p { margin: 5px 0 0; font-size: 26px; font-weight: 800; color: #111827; }
        
        .card-income { background: linear-gradient(135deg, #ecfdf5, #d1fae5); border-left: 5px solid #10b981; color: #065f46; }
        .card-expense { background: linear-gradient(135deg, #fef2f2, #fee2e2); border-left: 5px solid #ef4444; color: #991b1b; }
        .card-net { background: linear-gradient(135deg, #eff6ff, #dbeafe); border-left: 5px solid #3b82f6; color: #1e40af; }

        .section-title { 
            font-size: 20px; 
            font-weight: 700; 
            margin-bottom: 20px; 
            color: #1f2937;
            display: flex; 
            align-items: center;
            gap: 10px;
        }
        
        .table-wrapper { flex-grow: 1; overflow-x: auto; }
        .table { width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 30px; }
        .table th { background-color: #f9fafb; color: #4b5563; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; border-bottom: 2px solid #e5e7eb; }
        .table td { padding: 15px; text-align: left; border-bottom: 1px solid #f3f4f6; font-size: 14px; }
        .table tbody tr:hover { background-color: #f9fafb; }
        
        .footer { 
            margin-top: auto; 
            padding-top: 30px; 
            border-top: 2px dashed #e5e7eb; 
            display: flex; 
            justify-content: space-between; 
            font-size: 13px; 
            color: #9ca3af; 
            font-weight: 500;
        }
        
        @media print { 
            body { background: #fff; padding: 0; }
            .report-container { box-shadow: none; border: none; max-width: 100%; width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
<div class="no-print" style="margin-bottom: 20px; text-align: right;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #4f46e5; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Print Report</button>
</div>

<div class="report-container">
    <div class="header">
        <div style="position: absolute; left: 0; top: 0; font-size: 50px; color: #e5e7eb;"><i class="fas fa-university"></i></div>
        <h1>Tameer-e-Millat Children Public School</h1>
        <p>Comprehensive Financial Intelligence Report</p>
        <p style="font-weight: 700; color: #4f46e5; margin-top: 15px; font-size: 18px; text-transform: uppercase; letter-spacing: 1px;">Period: <?php echo $monthName; ?></p>
    </div>

    <div class="summary-grid">
        <div class="summary-card card-income">
            <i class="fas fa-arrow-trend-up"></i>
            <div>
                <h4>Total Revenue</h4>
                <p>Rs. <?php echo number_format($total_income, 2); ?></p>
            </div>
        </div>
        <div class="summary-card card-expense">
            <i class="fas fa-arrow-trend-down"></i>
            <div>
                <h4>Total Outflow</h4>
                <p>Rs. <?php echo number_format($total_expenses, 2); ?></p>
            </div>
        </div>
        <div class="summary-card card-net">
            <i class="fas <?php echo $net_balance >= 0 ? 'fa-face-smile' : 'fa-face-frown'; ?>"></i>
            <div>
                <h4>Monthly Net</h4>
                <p>Rs. <?php echo number_format($net_balance, 2); ?></p>
            </div>
        </div>
    </div>

    <div class="section-title">
        <i class="fas fa-receipt" style="color: #ef4444;"></i> Expenditure Breakdown
    </div>
    
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Details / Particulars</th>
                    <th>Category</th>
                    <th style="text-align: right;">Amount (Rs)</th>
                </tr>
            </thead>
            <tbody>
                <!-- General Expenses -->
                <?php if (count($expense_details) > 0): ?>
                    <?php foreach ($expense_details as $exp): ?>
                        <tr>
                            <td style="color: #6b7280; font-weight: 500;"><?php echo date('d-M-Y', strtotime($exp['expense_date'])); ?></td>
                            <td style="font-weight: 600; color: #374151;"><?php echo htmlspecialchars($exp['title']); ?></td>
                            <td><span style="background: #fffbeb; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid #fde68a;"><?php echo htmlspecialchars($exp['category']); ?></span></td>
                            <td style="text-align: right; font-weight: 700; color: #ef4444;">- <?php echo number_format($exp['amount'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Salaries Summary -->
                <?php if ($total_salaries > 0): ?>
                    <tr style="background-color: #fdf2f8;">
                        <td style="color: #9ca3af;">-</td>
                        <td style="font-weight: 600; color: #be185d;">Staff Salaries Disbursement</td>
                        <td><span style="background: #fdf2f8; color: #be185d; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid #fbcfe8;">Payroll</span></td>
                        <td style="text-align: right; font-weight: 700; color: #be185d;">- <?php echo number_format($total_salaries, 2); ?></td>
                    </tr>
                <?php endif; ?>

                <?php if (count($expense_details) == 0 && $total_salaries == 0): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 50px; color: #9ca3af;">
                            <i class="fas fa-box-open" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                            No expenses recorded for this period.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr style="background: #f8fafc;">
                    <td colspan="3" style="text-align: right; padding: 20px; font-weight: 800; color: #475569; font-size: 16px;">TOTAL EXPENDITURE</td>
                    <td style="text-align: right; padding: 20px; font-weight: 800; color: #ef4444; font-size: 18px;">Rs. <?php echo number_format($total_expenses, 2); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="section-title">
        <i class="fas fa-piggy-bank" style="color: #10b981;"></i> Revenue Streams
    </div>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px;">
        <div style="font-size: 30px; color: #10b981;"><i class="fas fa-hand-holding-dollar"></i></div>
        <p style="font-size: 14px; color: #166534; margin: 0;">
            Primary revenue for this month is sourced from <strong>Tuition Fees</strong> collection. 
            Detailed class-wise collection performance can be audited through the <strong>Monthly Performance Report</strong>.
        </p>
    </div>

    <div class="footer">
        <div>
            <p>Generated by: <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            <p>Timestamp: <?php echo date('d-M-Y H:i:s'); ?></p>
        </div>
        <div style="text-align: center;">
            <div style="width: 200px; border-bottom: 2px solid #e5e7eb; margin-bottom: 5px;"></div>
            <p>Authorized Controller</p>
        </div>
    </div>
</div>
</body>
</html>
