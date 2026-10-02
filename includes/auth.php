<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"
    ]);
    session_start();
}

function require_login(): void {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function require_admin(): void {
    require_login();

    if (($_SESSION["role"] ?? "") !== "admin") {
        http_response_code(403);
        ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <title>Access denied · ResultFlow</title>
            <link rel="stylesheet" href="assets/style.css">
        </head>
        <body class="login-page">
            <div class="login-card">
                <div class="login-copy">
                    <p class="eyebrow">Permission required</p>
                    <h1>Access denied</h1>
                    <p>Your account does not have permission to access this page.</p>
                </div>
                <a class="primary-btn full" href="dashboard.php">Back to dashboard</a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
