<!-- Exercise 3.4: Append to a File
1. Open `note.txt` in append mode (`"a"`)
2. Add a new line: `"Appended via PHP tutorial."`
3. Close and reopen in read mode to display updated content -->

<?php
    $fileA = fopen("note.txt", "a");

    fwrite($fileA, "Appended via PHP tutorial.\n");
    fclose($fileA);

    $fileR = fopen("note.txt", "r");
    $content = fread($fileR, filesize("note.txt"));

    echo $content;

    fclose($fileR);
?>