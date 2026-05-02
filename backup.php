<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$host = 'localhost';
$db_name = 'tmcps_db';
$username = 'root';
$password = '';

if (isset($_GET['action']) && $_GET['action'] == 'download') {
    // Generate backup
    $mysqli = new mysqli($host, $username, $password, $db_name);
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    
    $tables = array();
    $result = $mysqli->query("SHOW TABLES");
    while($row = $result->fetch_row()){
        $tables[] = $row[0];
    }
    
    $sqlScript = "";
    foreach($tables as $table) {
        // Prepare SQLscript for creating table structure
        $query = "SHOW CREATE TABLE $table";
        $result = $mysqli->query($query);
        $row = $result->fetch_row();
        
        $sqlScript .= "\n\n" . $row[1] . ";\n\n";
        
        $query = "SELECT * FROM $table";
        $result = $mysqli->query($query);
        
        $columnCount = $result->field_count;
        
        for ($i = 0; $i < $columnCount; $i ++) {
            while ($row = $result->fetch_row()) {
                $sqlScript .= "INSERT INTO $table VALUES(";
                for ($j = 0; $j < $columnCount; $j ++) {
                    $row[$j] = $row[$j];
                    
                    if (isset($row[$j])) {
                        $sqlScript .= '"' . $mysqli->real_escape_string($row[$j]) . '"';
                    } else {
                        $sqlScript .= '""';
                    }
                    if ($j < ($columnCount - 1)) {
                        $sqlScript .= ',';
                    }
                }
                $sqlScript .= ");\n";
            }
        }
        $sqlScript .= "\n"; 
    }
    
    $backup_file_name = $db_name . '_backup_' . time() . '.sql';
    
    ob_get_clean();
    header('Content-Type: application/x-sql');
    header('Content-Disposition: attachment; filename=' . $backup_file_name);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Content-Length: ' . strlen($sqlScript));
    echo $sqlScript;
    exit;
}

require_once 'includes/header.php';
?>

<div class="topbar-title" style="margin-bottom: 20px;">System Backup</div>

<div class="dashboard-grid">
    <div class="stat-card" style="display: block;">
        <h3 style="margin-bottom: 15px;">Database Backup</h3>
        <p style="margin-bottom: 20px; color: var(--text-muted);">
            Download a complete backup of your database including all student records, staff details, attendance, fees, and results. Keep this file safe.
        </p>
        <a href="backup.php?action=download" class="btn"><i class="fas fa-download"></i> Download SQL Backup</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
