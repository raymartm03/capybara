<?php
require_once __DIR__ . '/controllers/Usercontroller.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errorMessage = 'Please enter both username and password.';
    } elseif (Usercontroller::login($username, $password)) {
        header('Location: index.php');
        exit();
    } else {
        $errorMessage = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - My Playlist</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: transparent;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            overflow-x: hidden;
        }

        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            object-fit: cover;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 28px;
            border-radius: 10px;
            background-color: rgba(0,0,0,0.36);
            border: 1px solid rgba(139,69,19,0.6);
            box-shadow: 0 8px 24px rgba(0,0,0,0.45);
        }

        h1 {
            color: #fff;
            font-weight: 700;
            text-align: center;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #fff;
            text-align: center;
            margin-bottom: 18px;
            opacity: 0.95;
        }

        .form-label {
            color: #fff;
            font-weight: 600;
        }

        .form-control {
            background-color: #fff;
            color: #111;
            border: 1px solid rgba(139,69,19,0.35);
            padding: 10px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: rgba(139,69,19,0.75);
        }

        .btn-primary {
            background-color: #d2b48c;
            border-color: #8b4513;
            color: #111;
            font-weight: 700;
            width: 100%;
            padding: 10px 14px;
        }

        .btn-primary:hover {
            background-color: #c9a86f;
            color: #111;
        }

        .alert {
            background-color: rgba(255,255,255,0.12);
            color: #fff;
            border: 1px solid rgba(220,80,80,0.7);
        }
    </style>
</head>
<body>

<video class="video-background" autoplay loop muted>
    <source src="/capybara/Capybara Coffee Time.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<div class="login-container">

    <h1>My Playlist</h1>
    <p class="subtitle">Login to your account</p>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

</div>

</body>
</html>
