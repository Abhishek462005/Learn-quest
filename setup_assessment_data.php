<?php
// Comprehensive fix for student assessment visibility
require_once 'config/database.php';

try {
    $db = getDBConnection();
    
    echo "Setting up assessment data...\n";
    
    // 1. Ensure semesters exist
    $semesters = [
        [1, '1st Semester', 'First Semester'],
        [2, '2nd Semester', 'Second Semester'],
        [3, '3rd Semester', 'Third Semester'],
        [4, '4th Semester', 'Fourth Semester']
    ];
    
    foreach ($semesters as $sem) {
        $stmt = $db->prepare("INSERT IGNORE INTO semesters (id, name, description) VALUES (?, ?, ?)");
        $stmt->execute($sem);
    }
    
    // 2. Create sample teacher if not exists
    $stmt = $db->prepare("INSERT IGNORE INTO teachers (id, name, email, password, subject) VALUES (1, 'Demo Teacher', 'teacher@learnquest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Computer Science')");
    $stmt->execute();
    
    // 3. Create sample student if not exists
    $stmt = $db->prepare("INSERT IGNORE INTO students (id, student_id, name, email, password, class, semester) VALUES (1, 'STU001', 'Alice Johnson', 'alice@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Class 10A', 1)");
    $stmt->execute();
    
    // 4. Create sample topics
    $topics = [
        [1, 1, 1, 'Introduction to Programming', 'Basic programming concepts'],
        [2, 1, 1, 'Data Structures', 'Arrays, lists, and structures'],
        [3, 1, 2, 'Web Development', 'HTML, CSS, JavaScript basics']
    ];
    
    foreach ($topics as $topic) {
        $stmt = $db->prepare("INSERT IGNORE INTO topics (id, teacher_id, semester_id, title, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute($topic);
    }
    
    // 5. Create sample questions
    $questions = [
        [1, 1, 'What is a variable in programming?', 'A fixed value', 'A named storage location', 'A function', 'A loop', 'B', 'easy'],
        [2, 1, 'Which is a loop structure?', 'if-else', 'switch', 'for', 'function', 'C', 'easy'],
        [3, 1, 'What does HTML stand for?', 'High Tech Modern Language', 'HyperText Markup Language', 'Home Tool Markup Language', 'Hyperlink and Text Markup Language', 'B', 'easy'],
        [4, 2, 'What is the time complexity of array access?', 'O(1)', 'O(n)', 'O(log n)', 'O(n²)', 'A', 'medium'],
        [5, 2, 'Which data structure uses LIFO?', 'Queue', 'Stack', 'Array', 'Tree', 'B', 'medium'],
        [6, 3, 'What is CSS used for?', 'Database queries', 'Styling web pages', 'Server-side scripting', 'Data storage', 'B', 'easy']
    ];
    
    foreach ($questions as $q) {
        $stmt = $db->prepare("INSERT IGNORE INTO questions (id, topic_id, question, option_a, option_b, option_c, option_d, correct_answer, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($q);
    }
    
    // 6. Create sample assessments
    $assessments = [
        [1, 1, 'Programming Basics Quiz', 'Test your basic programming knowledge', '2024-01-01 00:00:00', '2024-12-31 23:59:59', 30, 1],
        [2, 2, 'Data Structures Assessment', 'Assessment on data structures concepts', '2024-01-01 00:00:00', '2024-12-31 23:59:59', 45, 1],
        [3, 3, 'Web Development Test', 'Basic web development concepts', '2024-01-01 00:00:00', '2024-12-31 23:59:59', 30, 1]
    ];
    
    foreach ($assessments as $ass) {
        $stmt = $db->prepare("INSERT IGNORE INTO assessments (id, topic_id, title, description, start_time, end_time, duration_minutes, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($ass);
    }
    
    // 7. Link questions to assessments
    $assessment_questions = [
        [1, 1, 1, 1], [2, 1, 2, 2], [3, 1, 3, 3],
        [4, 2, 4, 1], [5, 2, 5, 2],
        [6, 3, 6, 1]
    ];
    
    foreach ($assessment_questions as $aq) {
        $stmt = $db->prepare("INSERT IGNORE INTO assessment_questions (id, assessment_id, question_id, question_order) VALUES (?, ?, ?, ?)");
        $stmt->execute($aq);
    }
    
    echo "Setup completed successfully!\n";
    echo "You can now:\n";
    echo "1. Login as student with email: alice@school.com, password: password\n";
    echo "2. Access assessments at: student/dashboard.php\n";
    echo "3. Run diagnostic at: diagnostic_assessment.php\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
