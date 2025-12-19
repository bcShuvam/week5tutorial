<!-- Exercise 2.1: Common String Functions
Create a script that:
1. Takes a string: `"Full Stack Development with PHP"`
2. Uses:
   - `strlen()` to output length
   - `str_word_count()` to count words
   - `strrev()` to reverse the string
   - `strpos()` to find position of `"PHP"`
   - `str_replace()` to replace `"PHP"` with `"JavaScript"` -->

<?php
    // Given string
    $text = "Full Stack Development with PHP";
    echo $text . "<br>";

    // 1. strlen()
    echo "Length of string strlen(): " . strlen($text) . "<br>";

    // 2. str_word_count()
    echo "Word count str_word_count(): " . str_word_count($text) . "<br>";

    // 3. strrev()
    echo "Reversed string strrev(): " . strrev($text) . "<br>";

    // 4. strpos()
    echo "Position of 'PHP' strpos(): " . strpos($text, "PHP") . "<br>";

    // 5. str_replace()
    echo "After replacement str_replace(): " . str_replace("PHP", "JavaScript", $text);
?>
