<?php
require_once 'config/database.php';

try {
    $db = getDBConnection();
    $stmt = $db->prepare("SELECT email, password FROM teachers WHERE email = 'teacher@learnquest.com'");
    $stmt->execute();
    $teacher = $stmt->fetch();

    if ($teacher) {
        echo "Email: " . $teacher['email'] . "<br>";
        echo "Password Hash: " . $teacher['password'] . "<br>";
    } else {
        echo "Teacher not found.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
