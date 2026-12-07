<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5A - Question 1</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 520px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background: #e8eef7; }
    </style>
</head>
<body>
<h2>My Personal Details</h2>
<?php
$name = "Ahmed Yaser Mohamed";
$matric = "AI250014";
$course = "Computer Networks"; // Confirm the official programme name before submission.
$year = "Year 2";              // Update if your current year is different.
$address = "Batu Pahat, Johor, Malaysia"; // Replace with your full address if required.
?>
<table>
    <tr><th>Information</th><th>Details</th></tr>
    <tr><td>Name</td><td><?php echo htmlspecialchars($name); ?></td></tr>
    <tr><td>Matric Number</td><td><?php echo htmlspecialchars($matric); ?></td></tr>
    <tr><td>Course</td><td><?php echo htmlspecialchars($course); ?></td></tr>
    <tr><td>Year of Study</td><td><?php echo htmlspecialchars($year); ?></td></tr>
    <tr><td>Address</td><td><?php echo htmlspecialchars($address); ?></td></tr>
</table>
</body>
</html>