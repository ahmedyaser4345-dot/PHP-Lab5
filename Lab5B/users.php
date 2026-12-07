<?php
require_once "auth.php";
require_once "db.php";
$result = $conn->query("SELECT matric, name, role FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Users</title><link rel="stylesheet" href="style.css"></head>
<body><main class="wide">
<div class="top"><h1>Users List</h1><p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?> | <a href="logout.php">Logout</a></p></div>
<table><tr><th>Matric</th><th>Name</th><th>Level</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row["matric"]); ?></td>
<td><?php echo htmlspecialchars($row["name"]); ?></td>
<td><?php echo htmlspecialchars($row["role"]); ?></td>
<td><a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a> |
<a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</main></body></html>