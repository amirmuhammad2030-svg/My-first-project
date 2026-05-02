<?php
require 'config/database.php';
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        date_posted DATE NOT NULL
    )");
    
    // Check if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM notices");
    if($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO notices (title, content, date_posted) VALUES ('Welcome to TMCPS', 'The new management system is now live and fully operational.', CURDATE())");
        $pdo->exec("INSERT INTO notices (title, content, date_posted) VALUES ('Upcoming Exams', 'Please ensure all students are notified about the upcoming exam schedules.', CURDATE())");
    }
    echo "DB updated successfully.";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
