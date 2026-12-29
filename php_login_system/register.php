<?php

require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '' ;
$success = '' ;

$name = '' ;
$email = '' ;

if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {
    verifyCsrfToken();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        $email === '' ||
        $password === ''
    ){
        $error = 'Please fill in all fields.';
    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error = 'Please enter a valid email address';
    }elseif(
        mb_strlen($name,'UTF-8') > 100 ||
        strlen($email) > 150
    ){
        $error = 'Password must be at least 8 characters.';
    }else{

        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);

        if ($stmt->fetch()){
            $error = 'This email already registered .';
        }else{
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
            $stmt = $pdo->prepare(
                'INSERT INTO users (name,email,password)
                VALUE(?,?,?)'
            );
            $stmt->execute([
                $name,
                $email,
                $passwordHash,
            ]);

            $success = 'Registration successful. You can now login';

            $name = '' ;
            $email = '' ;
        }
    }
}

?>
<!-- register form  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | PHP Auth</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="auth-container">

        <div class="auth-card">
            <a href="index.php" class="logo">DevAuth <span>.</span></a>
                <h1>Create account</h1>
                <p class="subtitle">Create your account to get started</p>
                <?php if ($error): ?>
                    <div class="alert error">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert success">
                        <?=  e($success) ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="register.php">
                    <input
                     type="hidden"
                     name="csrf_token"
                     value="<?= e(csrfToken()) ?>"
                    >
                    <div class="form-group">
                        <label for="name">Full name</label>
                    <input
                     type="text"
                     name="name"
                     id="name"
                     placeholder="your name"
                     value="<?= e($name) ?>"
                     maxlength="100"
                     required
                    >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                         type="email"
                         id="email"
                         name="email"
                         placeholder="you@gmail.com"
                         value="<?= e($email) ?>"
                         maxlength="150"
                         required
                         >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                         type="password"
                         id="password"
                         name="password"
                         placeholder="At least 8 characters"
                         minlength="8"
                         required
                        >
                    </div>
                    <button type="submit">
                        Create account
                    </button>
                </form>
                <p class="auth-footer">
                    Already have an account ?
                    <a href="login.php">Sign In</a>
                </p>
        </div>
    </div>
    
</body>
</html>