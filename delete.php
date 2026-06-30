<?php
require_once __DIR__ . '/controllers/Usercontroller.php';
Usercontroller::requireLogin();

$id = intval($_GET['id'] ?? 0);
$song = Usercontroller::findSong($id);

if (!$song) {
    header('Location: index.php');
    exit();
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm'])) {
        $deleted = Usercontroller::deleteSong($id);
        if ($deleted) {
            header('Location: index.php');
            exit();
        }
        $errorMessage = 'Unable to delete the song. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Delete Song</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #fff;
            background: transparent;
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

        .container {
            position: relative;
            z-index: 1;
            padding: 40px 20px;
            margin-top: 20px;
            max-width: 720px;
        }

        h1 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .card-container {
            background-color: rgba(0,0,0,0.36);
            border: 1px solid rgba(139,69,19,0.6);
            border-radius: 8px;
            padding: 20px;
        }

        .alert-warning {
            background-color: rgba(255,193,7,0.12);
            border: 1px solid rgba(255,193,7,0.6);
            color: #fff;
            font-weight: 600;
            padding: 10px 14px;
        }

        .card {
            background-color: rgba(0,0,0,0.28);
            border: 1px solid rgba(139,69,19,0.5);
        }

        .card-body {
            color: #fff;
            font-weight: 600;
        }

        .btn-danger {
            background-color: #dc504f;
            border-color: #8b0000;
            color: #fff;
            font-weight: 700;
            width: 100%;
            padding: 10px 14px;
        }

        .btn-secondary {
            background-color: rgba(200,200,200,0.95);
            border-color: rgba(150,150,150,0.85);
            color: #111;
            font-weight: 700;
            width: 100%;
            padding: 10px 14px;
            margin-top: 8px;
        }

        p { margin-bottom: .5rem; }
    </style>
</head>
<body>

<video class="video-background" autoplay loop muted>
    <source src="/capybara/Capybara Coffee Time.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<div class="container">

    <h1>Delete Song</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card-container">
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <div class="alert-warning">
                    <p class="mb-0">Are you sure you want to delete this song?</p>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <p><strong>Title:</strong> <?= htmlspecialchars($song['title'], ENT_QUOTES) ?></p>
                        <p><strong>Artist:</strong> <?= htmlspecialchars($song['artist'], ENT_QUOTES) ?></p>
                        <p><strong>Album:</strong> <?= htmlspecialchars($song['album'], ENT_QUOTES) ?></p>
                        <p><strong>Genre:</strong> <?= htmlspecialchars($song['genre'], ENT_QUOTES) ?></p>
                        <p class="mb-0"><strong>Release Year:</strong> <?= htmlspecialchars($song['release_year'], ENT_QUOTES) ?></p>
                    </div>
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="confirm" value="yes">
                    <button type="submit" class="btn btn-danger">Yes, Delete Song</button>
                    <a href="/capybara/index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>

        </div>
    </div>

</div>

</body>
</html>
