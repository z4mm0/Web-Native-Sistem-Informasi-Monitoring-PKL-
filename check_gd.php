<?php
echo "GD extension loaded: " . (extension_loaded('gd') ? 'Yes' : 'No') . "\n";
echo "GD functions available: " . (function_exists('imagecreatetruecolor') ? 'Yes' : 'No') . "\n";
?>
