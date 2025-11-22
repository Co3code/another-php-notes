<?php

require "my_function.php";

multiplysSelf(2);
echo "<br>";

// Including the same file again
require "my_function.php";
// This will cause a fatal error because the function inside the file
// will be defined a second time

multiplysSelf(5);

// Explanation:
// Using 'require' loads the file every time it is executed.
// If that file defines a function, PHP attempts to redefine it,
// which results in a fatal error.
