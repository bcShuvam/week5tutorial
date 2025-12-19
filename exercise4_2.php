<!-- Exercise 4.2: Error Handling with die()
Simulate a missing file scenario:
1. Try to `require` a non-existent file `"config.php"`
2. Use `die()` with a friendly message: `"Required file not found. Contact admin."`
3. Observe script termination -->

<?php
    if (!file_exists('config.php')) {
        die("Required file not found. Contact admin.");
    }

    require 'config.php';

    echo "<p>This line will not be executed if config.php is missing.</p>";
?>
