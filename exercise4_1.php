<!-- Exercise 4.1: Include & Require
1. Create `header.php` with an `<h1>Welcome to PHP Tutorial</h1>`
2. Create `footer.php` with `<p>© 2025 Tutorial Session</p>`
3. Create `index.php` that uses:
   - `require` for `header.php`
   - `include` for `footer.php`
   - Add some content between them -->

<?php
   require 'header.php';
   ?>

   <p>This is the main content of the page.</p>
   <p>You are learning how include and require work in PHP.</p>

   <?php
   include 'footer.php';
?>

