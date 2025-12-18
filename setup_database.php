<?php
// Database setup script for LearnQuest
require_once 'config/database.php';

try {
    $db = getDBConnection();
    
    // Check if tables exist
    $tables = ['teachers', 'students', 'semesters', 'topics', 'questions', 'assessments'];
    
    echo "<h1>Database Setup Check</h1>";
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<p style='color: green'>✓ $table table exists ($count records)</p>";
        } catch (Exception $e) {
            echo "<p style='color: red'>✗ $table table missing: " . $e->getMessage() . "</p>";
        }
    }
    
    // Insert sample data if tables are empty
    if ($teacher_count == 0) {
        $hashed_password = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO teachers (name, email, password, subject) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Demo Teacher', 'teacher@learnquest.com', $hashed_password, 'Computer Science']);
        echo "<p style='color: green'>✓ Sample teacher added</p>";
    }
    
    echo "<p><a href='test_login_register.php'>Go to Test Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red'>Database error: " . $e->getMessage() . "</p>";
}
?>
