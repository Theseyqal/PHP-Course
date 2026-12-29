<?php

require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please fill in all fields .';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id , name, email, password
            FROM users
            WHERE email = ?'
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<!-- login form -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | PHP Auth</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <a href="index.php" class="logo">DevAuth<span>.</span></a>

            <h1>Welcome Back</h1>
            <p class="subtitle">Sign in to continue to your account .</p>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>">
                <div class="form-group">
                    <label for="email"> Email Address </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="you@gmail.com"
                        value="<?= e($email) ?>"
                        maxlength="150"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required>
                </div>
                <button  type="submit">
                    Sign In
                </button>
            </form>

            <p class="auth-footer">
                Don't have an account?
                    <a href="register.php">Create one</a>
            </p>
        </div>
    </div>
</body>

</html>