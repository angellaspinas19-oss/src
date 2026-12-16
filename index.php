
<?php
session_start();

// If already logged in, go to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Secure Login System</title>

    <link rel="stylesheet" href="assets/style.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-card {
            background: white;
            padding: 45px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .welcome-card h1 {
            color: #172554;
            margin-bottom: 15px;
        }

        .welcome-card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .welcome-card a {
            display: block;
            padding: 13px;
            margin-top: 12px;
            border-radius: 8px;
            text-decoration: none;
            background: #2563eb;
            color: white;
        }

        .welcome-card a:hover {
            background: #1d4ed8;
        }

        .welcome-card .register {
            background: #172554;
        }
    </style>

</head>

<body>

    <div class="welcome-card">

        <h1>Welcome to Our Portal</h1>

        <p>
            A secure school management portal
            for Administrators, Instructors,
            and Students.
        </p>

        <a href="login.php">
            Login to Your Account
        </a>

        <a href="register.php" class="register">
            Create Student Account
        </a>

    </div>

</body>
</html>
