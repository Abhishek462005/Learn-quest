<?php
// Script to display the last few lines of the error log
$log_file = 'C:/xampp/apache/logs/error.log'; // Updated path for XAMPP

if (file_exists($log_file)) {
    $lines = file($log_file);
    $last_lines = array_slice($lines, -50); // Get the last 50 lines
    echo "<pre>" . implode("", $last_lines) . "</pre>";
} else {
    echo "Log file does not exist.";
}
?>
