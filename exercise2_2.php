<!-- Exercise 2.2: Explode & Implode
1. Start with: `"apple,banana,grape,orange"`
2. Use `explode()` to split into an array by commas
3. Print each fruit on a new line using a loop
4. Use `implode()` to join the array back with `" | "` separator and echo -->

<?php
    $fruits = "apple,banana,grape,orange";

    // 2. explode() - convert to array
    $fruitsArray = explode(",", $fruits);

    // 3. Print each fruit on a new line
    echo "List of fruits:<br>";
    foreach ($fruitsArray as $fruit) {
        echo $fruit . "<br>";
    }

    echo "<br>";

    // 4. implode() - join back with " | "
    $joinedString = implode(" | ", $fruitsArray);

    echo "Joined string: " . $joinedString;
?>
