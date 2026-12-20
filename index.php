<?php
session_start();
include("includes/config.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        /* Plain text password check (as per your project) */
        if ($password === $user['password']) {

            /* IMPORTANT: stabilize session */
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];

            /* Role-based redirect */
            switch ($user['role_id']) {
                case 1:
                    header("Location: admin/dashboard.php");
                    exit;
                case 2:
                    header("Location: doctor/dashboard.php");
                    exit;
                case 3:
                    header("Location: patient/dashboard.php");
                    exit;
                case 4:
                    header("Location: pharmacy/dashboard.php");
                    exit;
                case 5:
                    header("Location: reception/dashboard.php");
                    exit;
                case 6:   // ✅ LAB ROLE
                    header("Location: lab/dashboard.php");
                    exit;
                default:
                    $error = "Invalid user role.";
            }

        } else {
            $error = "Invalid password.";
        }

    } else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | MMS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #74ebd5, #9face6);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            width: 380px;
        }
    </style>
</head>
<body>

<div class="card shadow-lg p-4">
    <h3 class="text-center mb-3">Login</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
