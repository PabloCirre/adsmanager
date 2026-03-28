<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

echo "<h2>Diagnostic Check for AdsManager.cloud</h2>";

// 1. Check if DB file exists
$db_file = __DIR__ . '/includes/adsmanager.db';
if (file_exists($db_file)) {
    echo "<p style='color:green;'>✓ Database file exists: " . $db_file . "</p>";
} else {
    echo "<p style='color:orange;'>! Database file does not exist yet. Attempting to create...</p>";
}

// 2. Test Write
try {
    $test_name = "Test User " . time();
    $test_email = "test_" . time() . "@example.com";
    $test_pass = "password123";
    
    $result = user_register($test_name, $test_email, $test_pass);
    
    if ($result === true) {
        echo "<p style='color:green;'>✓ SUCCESS: Test user registered successfully.</p>";
        
        // Cleanup test user
        $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$test_email]);
        echo "<p style='color:green;'>✓ SUCCESS: Test user cleaned up.</p>";
    } else {
        echo "<p style='color:red;'>X FAILURE: " . $result . "</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>X SYSTEM ERROR: " . $e->getMessage() . "</p>";
    echo "<p>Checking permissions for " . dirname($db_file) . ": " . substr(sprintf('%o', fileperms(dirname($db_file))), -4) . "</p>";
}
