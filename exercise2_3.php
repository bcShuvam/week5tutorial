<!-- Exercise 2.3: String Security
Create a form-handling simulation:
1. Define a user input string: `"<script>alert('hack');</script> Welcome"`
2. Use `htmlspecialchars()` to make it safe for HTML output
3. Use `trim()` on `"  Hello World  "` and show before/after results -->

<?php
    // 1. User input containing a harmful script
    $input = "<script>alert('hack');</script> Welcome";

    // Use htmlspecialchars() to convert special characters to HTML entities
    $safeOutput = htmlspecialchars($input);

    echo "Original Input: $input <br>";
    echo "Safe Output: $safeOutput <br><br>";

    // 3. Using trim() on a string with spaces
    $text = "  Hello World  ";

    echo "Before trim: '$text'<br>";
    echo "After trim: '" . trim($text) . "'<br>";
?>