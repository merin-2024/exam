<!DOCTYPE html>
<html>
<head><title>Student Array Sorting</title></head>
<body style="font-family: Arial; padding: 20px;">
<h2>Student Array Sorting in PHP</h2>
<?php
$students = array("Merin", "Aisha", "Rahul", "Nikhil", "Sneha");

echo "<h3>Original Array:</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

asort($students);
echo "<h3>Sorted Using asort (Ascending):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

arsort($students);
echo "<h3>Sorted Using arsort (Descending):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>
</body>
</html>
