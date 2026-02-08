<?php
echo "<h2>Files in current directory:</h2>";
echo "<ul>";
$files = scandir(__DIR__);
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        $color = (strpos($file, 'service') !== false) ? 'blue' : 'black';
        echo "<li style='color: $color;'><strong>$file</strong></li>";
    }
}
echo "</ul>";

echo "<h2>Checking specific files:</h2>";
$important_files = ['service_catalogue.php', 'service_detail.php', 'index.php'];
foreach($important_files as $file) {
    if(file_exists($file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file NOT FOUND</p>";
    }
}
?>