
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "student"
) {
    http_response_code(403);
    exit("Access denied. Student access only.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <!-- Connect External CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            SecureLogin
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="student.php" class="active">Dashboard</a>
            </li>
            <li>
                <a href="#">My Courses</a>
            </li>
            <li>
                <a href="#">My Profile</a>
            </li>
            <li>
                <a href="logout.php">Logout</a>
            </li>
        </ul>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="dashboard-header">
            <div>
                <h1>Student Dashboard</h1>
                <p class="user-info">
                    Welcome to your student workspace!
                </p>
            </div>
        </div>

        <!-- WELCOME PANEL -->
        <div class="panel">

            <h2>
                Welcome,
                <?= htmlspecialchars($_SESSION["full_name"]) ?>!
            </h2>

            <p>
                You are successfully logged in as a Student.
                Access your student account and manage your learning activities here.
            </p>

        </div>

        <!-- DASHBOARD CARDS -->
        <div class="stats-grid">

            <div class="stat-card">
                <h3>My Courses</h3>
                <div class="number">0</div>
                <p class="user-info">Enrolled courses</p>
            </div>

            <div class="stat-card">
                <h3>My Activities</h3>
                <div class="number">0</div>
                <p class="user-info">Learning activities</p>
            </div>

            <div class="stat-card">
                <h3>Account Status</h3>
                <div class="number">Active</div>
                <p class="user-info">Your account is active</p>
            </div>

        </div>

        <!-- STUDENT INFORMATION -->
        <div class="panel">

            <h2>Student Information</h2>

            <p>
                <strong>Name:</strong>
                <?= htmlspecialchars($_SESSION["full_name"]) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= htmlspecialchars($_SESSION["email"]) ?>
            </p>

            <p>
                <strong>Role:</strong>
                Student
            </p>

        </div>

        <div class="footer">
            Secure Login Domain System &copy; 2026
        </div>

    </main>

</div>

</body>
</html>
