<?php
require_once 'config/database.php';

try {
    $db = getDBConnection();
    
    // Update teacher password
    $hashed_password = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE teachers SET password = ? WHERE email = 'teacher@learnquest.com'");
    $stmt->execute([$hashed_password]);
    
    echo "Teacher password has been reset successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
