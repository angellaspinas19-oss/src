
<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Redirect based on user role
switch ($_SESSION["role"]) {

    case "admin":
        header("Location: admin.php");
        exit;

    case "instructor":
        header("Location: instructor.php");
        exit;

    case "student":
        header("Location: student.php");
        exit;

    default:
        session_unset();
        session_destroy();

        header("Location: login.php");
        exit;
}
?>
