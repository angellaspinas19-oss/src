
<?php
require_once "db.php";
session_start();

// Local access only
$allowed = ["127.0.0.1", "::1"];

if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", $allowed, true)) {
    http_response_code(403);
    exit("Local access only.");
}

// Find existing administrator
$stmt = $pdo->query(
    "SELECT id, full_name, email FROM users
     WHERE role = 'admin' LIMIT 1"
);

$admin = $stmt->fetch();

if (!$admin) {
    exit("No administrator account found.");
}

$message = "";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        $message = "Invalid request.";
    } else {

        $password = $_POST["password"] ?? "";
        $confirm = $_POST["confirm_password"] ?? "";

        if (strlen($password) < 12) {
            $message = "Password must have at least 12 characters.";
        } elseif ($password !== $confirm) {
            $message = "Passwords do not match.";
        } else {

            $hashed = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $update = $pdo->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->execute([
                $hashed,
                $admin["id"]
            ]);

            exit(
                "Admin password successfully reset. "
                . "Delete reset_admin.php now."
            );
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
</head>
<body>

<h2>Reset Administrator Password</h2>

<p>Account: <?= htmlspecialchars($admin["email"]) ?></p>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
    >

    <label>New Password</label><br>
    <input type="password" name="password"
           minlength="12" required>

    <br><br>

    <label>Confirm New Password</label><br>
    <input type="password" name="confirm_password"
           minlength="12" required>

    <br><br>

    <button type="submit">Reset Password</button>

</form>

</body>
</html>
