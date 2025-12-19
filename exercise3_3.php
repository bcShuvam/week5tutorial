<!-- Exercise 3.3: Read Line by Line
1. Reopen `note.txt`
2. Use a `while` loop with `fgets()` and `feof()` to read and echo each line
3. Close the file -->

<?php
    $file = fopen("note.txt", "r");

    while(!feof($file)){
        $line = fgets($file);
        echo $line. "<br>";
    }

    fclose($file);
?>