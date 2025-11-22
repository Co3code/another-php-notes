<?php

// This will include the file only once
require_once "my_function.php";

multiplysSelf(2); // Output: 4
echo "<br>";

// Even if this line runs again,
// require_once will not include the file again
require_once "my_function.php";

multiplysSelf(5); // Output: 25

// Explanation:
// 'require_once' checks if the file has already been loaded.
// If it was, PHP will skip it.
// This prevents function redeclaration errors.
