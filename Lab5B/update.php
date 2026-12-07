<?php
require_once "auth.php";
require_once "db.php";
$matric = trim($_GET["matric"] ?? $_POST["matric"] ?? "");
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $role = $_POST["role"] ?? "";
    if ($name === "" || !in_array($role, ["student", "lecturer"], true)) {
        $message = "Please enter a valid name and access level.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
        $stmt->bind_param("sss", $name, $role, $matric);
        $stmt->execute();
        $stmt->close();
        header("Location: users.php");
        exit;
    }
}
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$user) { http_response_code(404); die("User not found."); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Update User</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card"><h1>Update User</h1>
<?php if ($message): ?><p class="error"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>">
<label>Matric</label><input value="<?php echo htmlspecialchars($user["matric"]); ?>" disabled>
<label>Name</label><input name="name" maxlength="100" value="<?php echo htmlspecialchars($user["name"]); ?>" required>
<label>Access Level</label><select name="role"><option value="student" <?php if ($user["role"]==="student") echo "selected"; ?>>student</option><option value="lecturer" <?php if ($user["role"]==="lecturer") echo "selected"; ?>>lecturer</option></select>
<button type="submit">Update</button> <a href="users.php">Cancel</a>
</form></main></body></html>