<?php
session_start();
require_once "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $plainPassword = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($plainPassword, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        header("Location: users.php");
        exit;
    } else {
        $error = "Invalid username or password, try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card">
<h1>Login</h1>
<?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="post">
<label>Matric:</label><input name="matric" maxlength="10" required>
<label>Password:</label><input type="password" name="password" required>
<button type="submit">Login</button>
</form>
<p><a href="register.php">Register</a> here if you have not.</p>
</main></body></html>