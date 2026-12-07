<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5A - Question 3</title>
</head>
<body>
<?php
function calculateArea($width, $length) {
    return $width * $length;
}

$width = 4;
$length = 2;
$area = calculateArea($width, $length);
?>
<p>The area of a rectangle with a width of
    <?php echo $width; ?> and <?php echo $length; ?>
    is <?php echo $area; ?>
</p>
</body>
</html>