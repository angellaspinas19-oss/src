
<?php
require_once "db.php";
session_start();

// Allow local computer access only
$allowed = ["127.0.0.1", "::1"];

if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", $allowed, true)) {
    http_response_code(403);
    exit("Setup is only available locally.");
}

// Check if an admin already exists
$count = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
)->fetchColumn();

if ($count > 0) {
    exit("An admin account already exists. Setup is closed.");
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        $message = "Invalid request.";
    } else {

        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if (
            $name === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 12
        ) {
            $message = "Enter valid details. Password must be at least 12 characters.";
        } else {

            $hashed = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (full_name, email, password, role)
                    VALUES (?, ?, ?, 'admin')"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashed
                ]);

                exit(
                    "Admin account created successfully! "
                    . "Delete create_admin.php now, then log in."
                );

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $message = "Account creation failed. Check the email or database.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Administrator</title>

    <!-- Connect External CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h2>Create Administrator</h2>

        <p class="auth-subtitle">
            Set up your secure system administrator account.
        </p>

        <?php if ($message !== ""): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
            >

            <div class="form-group">
                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    placeholder="Enter your full name"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password (minimum 12 characters)</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Create a strong password"
                    minlength="12"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Create Admin Account
            </button>

        </form>

        <div class="auth-footer">
            Secure Login Domain System
        </div>

    </div>

</div>

</body>
</html>
