<!-- Exercise 1.3: Variable Scope
Demonstrate local and global scope:
1. Define a global variable `$globalVar = "I am global"`
2. Create a function that tries to echo `$globalVar` inside (without `global` keyword)
3. Modify the function to use `global $globalVar` and echo it successfully -->

<?php
    $globalVar = "I am global";

    function withOutGlobalKeyword() {
        echo $globalVar; // Undefined variable
    }

    echo "Without global keyword:<br>";
    withOutGlobalKeyword();
    echo "<br><br>";

    function withGlobalKeyword() {
        global $globalVar;
        echo $globalVar;
    }

    echo "With global keyword:<br>";
    withGlobalKeyword();
?>