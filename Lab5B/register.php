<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $plainPassword = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($matric === "" || $name === "" || $plainPassword === "" ||
        !in_array($role, ["student", "lecturer"], true)) {
        $message = "Please complete all fields correctly.";
    } elseif (strlen($matric) > 10 || strlen($name) > 100) {
        $message = "Matric must be at most 10 characters and name at most 100 characters.";
    } else {
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);
        if ($stmt->execute()) {
            $message = "Registration successful. You can now log in.";
        } else {
            $message = ($stmt->errno === 1062) ? "This matric number is already registered." : "Registration failed.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card">
<h1>User Registration</h1>
<?php if ($message): ?><p class="message"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
<form method="post">
<label>Matric:</label><input name="matric" maxlength="10" required>
<label>Name:</label><input name="name" maxlength="100" required>
<label>Password:</label><input type="password" name="password" required>
<label>Role:</label><select name="role" required><option value="">Please select</option><option value="student">student</option><option value="lecturer">lecturer</option></select>
<button type="submit">Submit</button>
</form>
<p><a href="login.php">Login</a></p>
</main></body></html>