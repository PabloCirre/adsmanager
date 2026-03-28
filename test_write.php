<?php
$file = __DIR__ . '/includes/test_write.txt';
if (file_put_contents($file, 'test write ' . date('Y-m-d H:i:s'))) {
    echo "SUCCESS: Wrote to " . $file;
} else {
    echo "FAILURE: Could not write to " . $file;
    echo "<br>Permissions for " . dirname($file) . ": " . substr(sprintf('%o', fileperms(dirname($file))), -4);
}
