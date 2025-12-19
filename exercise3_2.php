<!-- Exercise 3.2: Read from a File
1. Open `note.txt` in read mode
2. Use `fread()` to read entire content and echo it
3. Close the file -->

<?php
    $file = fopen("note.txt", "r");

    $content = fread($file, filesize("note.txt"));

    echo $content;

    fclose($file);
?>