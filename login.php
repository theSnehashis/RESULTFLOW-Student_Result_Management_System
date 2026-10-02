<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"
    ]);
    session_start();
}

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Please enter a valid email address and password.";
    } else {
        $stmt = safe_prepare(
            $conn,
            "SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1"
        );

        if (!$stmt) {
            $error = "Unable to sign in right now. Please try again.";
        } else {
            $stmt->bind_param("s", $email);

            if (!$stmt->execute()) {
                $error = "Unable to sign in right now. Please try again.";
            } else {
                $result = $stmt->get_result();
                $user = $result ? $result->fetch_assoc() : null;

                if ($user && password_verify($password, $user["password"])) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = (int)$user["id"];
                    $_SESSION["user_name"] = $user["name"];
                    $_SESSION["role"] = $user["role"];
                    $stmt->close();

                    header("Location: dashboard.php");
                    exit;
                }

                $error = "Invalid email or password.";
            }

            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign in · ResultFlow</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<div class="login-card">
    <div class="login-brand">
        <span class="brand-logo">R</span>
        <div><b>ResultFlow</b><small>Academic Management</small></div>
    </div>

    <div class="login-copy">
        <p class="eyebrow">Welcome back</p>
        <h1>Sign in to ResultFlow</h1>
        <p>Manage students, subjects and academic results from one place.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-stack" novalidate>
        <label>Email
            <input type="email" name="email" required maxlength="150" value="<?= htmlspecialchars($_POST["email"] ?? "admin@resultflow.local") ?>" placeholder="you@example.com">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        </label>
        <button type="submit" class="primary-btn full">Sign in</button>
    </form>

    <div class="demo-note"><b>Demo account</b><br>admin@resultflow.local · Admin@123</div>
</div>
</body>
</html>
