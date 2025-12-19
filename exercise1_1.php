<!-- Exercise 1.1: Create a User-Defined Function.
Write a PHP script that defines a function called `greetUser()` which:
- Takes a parameter `$name`
- Returns a string: `"Hello, [name]! Welcome to PHP."`
- Call the function with your name and echo the result. -->

<?php
function greetUser($name)
{
    return "Hello, $name! Welcome to PHP.";
}

// Calling the function
echo greetUser("Shuvam");
?>