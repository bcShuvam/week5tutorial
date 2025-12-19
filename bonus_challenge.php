<?php
    $name = "John Doe";
    $email = "john@example.com";
    $message = "Hello there!";

    // 1. Sanitize inputs
    $name = htmlspecialchars(trim($name));
    $email = htmlspecialchars(trim($email));
    $message = htmlspecialchars(trim($message));

    // 2. Prepare the data string with timestamp
    $timestamp = date("Y-m-d H:i:s");
    $entry = "$timestamp,$name,$email,$message\n";

    // 3. Append to contacts.csv
    $file = 'contacts.csv';
    file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);

    // 4. Read all contacts
    $contacts = [];
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $contacts[] = str_getcsv($line);
        }
    }

    // 5. Display in HTML table
    echo "<h2>Contact Submissions</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Timestamp</th><th>Name</th><th>Email</th><th>Message</th></tr>";

    foreach ($contacts as $c) {
        echo "<tr>";
        foreach ($c as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
?>
