<!-- Create a function `calculateArea()` that:
- Accepts `$length` and `$width`
- Returns the area (`length * width`)
- Call it with values `(5, 10)` and display the result. -->

<?php
    function calculateArea($length, $width){
        return $length * $width;
    }

    echo 'Result: ' . calculateArea(5, 10);
?>