<!-- Exercise 3.1: Create and Write to a File
1. Use `fopen()` with mode `"w"` to create `note.txt`
2. Write two lines of text into it using `fwrite()`
3. Close the file with `fclose()` -->

<?php
    $file = fopen("note.txt", "w");
    fwrite($file, "This is first line.\n");
    fwrite($file, "This is second line.\n");
    fclose($file);
    echo "File created and written successfully!";
?>