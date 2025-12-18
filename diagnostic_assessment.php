<?php
// Diagnostic script to identify why students can't see exam questions
session_start();
require_once 'config/database.php';

echo "<h1>Assessment Diagnostic Report</h1>";

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    echo "<p style='color:red'>ERROR: Student not logged in</p>";
    exit;
}

echo "<p>Student ID: " . $_SESSION['student_id'] . "</p>";

try {
    $db = getDBConnection();
    
    // Check database connection
    echo "<p>Database connection: OK</p>";
    
    // Check if required tables exist
    $tables = ['students', 'assessments', 'questions', 'assessment_questions', 'topics', 'semesters'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p>Table '$table': EXISTS</p>";
        } else {
            echo "<p style='color:red'>Table '$table': MISSING</p>";
        }
    }
    
    // Check student record
    $stmt = $db->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $student = $stmt->fetch();
    
    if ($student) {
        echo "<p>Student record found: " . htmlspecialchars($student['name']) . "</p>";
        echo "<p>Student semester: " . $student['semester'] . "</p>";
    } else {
        echo "<p style='color:red'>ERROR: Student record not found</p>";
    }
    
    // Check available assessments
    echo "<h2>Available Assessments:</h2>";
    $stmt = $db->prepare("
        SELECT a.*, t.title as topic_title, t.semester_id 
        FROM assessments a 
        JOIN topics t ON a.topic_id = t.id 
        WHERE a.is_active = 1 
        AND t.semester_id = ?
    ");
    $stmt->execute([$student['semester']]);
    $assessments = $stmt->fetchAll();
    
    if (count($assessments) > 0) {
        foreach ($assessments as $assessment) {
            echo "<p>Assessment: " . htmlspecialchars($assessment['title']) . " (Topic: " . htmlspecialchars($assessment['topic_title']) . ")</p>";
            
            // Check questions for this assessment
            $stmt = $db->prepare("
                SELECT COUNT(*) as question_count 
                FROM questions q
                JOIN assessment_questions aq ON q.id = aq.question_id
                WHERE aq.assessment_id = ?
            ");
            $stmt->execute([$assessment['id']]);
            $count = $stmt->fetch();
            echo "<p>Questions available: " . $count['question_count'] . "</p><br>";
        }
    } else {
        echo "<p style='color:red'>No assessments found for semester " . $student['semester'] . "</p>";
    }
    
    // Check if any assessments exist at all
    $stmt = $db->query("SELECT COUNT(*) as total FROM assessments");
    $total = $stmt->fetch();
    echo "<p>Total assessments in system: " . $total['total'] . "</p>";
    
    // Check if any questions exist
    $stmt = $db->query("SELECT COUNT(*) as total FROM questions");
    $total = $stmt->fetch();
    echo "<p>Total questions in system: " . $total['total'] . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>Database error: " . $e->getMessage() . "</p>";
}
?>
