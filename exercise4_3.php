<!-- Exercise 4.3: Try...Catch
Write a script that:
1. Tries to divide by zero (trigger an error)
2. Catches the exception and echo a custom error message
3. Use `Exception` and `throw` for practice -->

<?php
    try {
        $numerator = 10;
        $denominator = 0;

        if ($denominator == 0) {
            throw new Exception("Cannot divide by zero!");
        }

        $result = $numerator / $denominator;
        echo "Result: $result";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    echo "<p>Script continues after handling the exception.</p>";
?>
