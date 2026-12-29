<?php 

require_once 'config/database.php';
require_once 'includes/auth.php';

if (!isLoggedIn()){
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, name, email, created_at
     FROM users
     WHERE id = ?'
);

$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch();

if ( !$user ) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!-- dashboard html -->
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PHP Auth</title>
    <link rel="stylesheet" href="assets/css/style.css">
 </head>
 <body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <a href="index.php" class="logo">DevAuth <span>.</span></a>
            <a href="logout.php" class="btn btn-outline">
                Logout
            </a>
        </header>
        <main class="dashboard-content">
            <div class="welcome-card">
                <span class="badge">Private Dashboard</span>

                <h1>
                    Welcome,<?= e($user['name']) ?>!
                </h1>

                <p>
                    You are successfully logged in.
                </p>
            </div>
            <div class="user-card">
                <h2>Account Information</h2>
                <div class="user-info">
                    <span>Full name</span>
                    <strong><?= e($user['name']) ?></strong>
                </div>
                <div class="user-info">
                    <span>Email Address</span>
                    <strong><?= e($user['email']) ?></strong>
                </div>
                <div class="user-info">
                    <span>Member Since</span>
                    <strong><?= e($user['created_at']) ?></strong>
                </div>
            </div>
        </main>
    </div>
    
 </body>
 </html>