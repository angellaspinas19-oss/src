
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "instructor"
) {
    http_response_code(403);
    exit("Access denied. Instructor access only.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructor Dashboard</title>
</head>
<body>

<h1>Instructor Dashboard</h1>

<h2>Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>!</h2>

<p>You are logged in as an Instructor.</p>

<a href="logout.php">Logout</a>

</body>
</html>
