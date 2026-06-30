<?php
require_once __DIR__ . '/controllers/Usercontroller.php';
Usercontroller::requireLogin();

$errorMessage = '';
$title = '';
$artist = '';
$album = '';
$genre = '';
$release_year = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $album = trim($_POST['album'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $release_year = trim($_POST['release_year'] ?? '');

    if ($title === '' || $artist === '' || $album === '' || $genre === '' || $release_year === '') {
        $errorMessage = 'Please fill in all fields.';
    } else {
        $added = Usercontroller::addSong([
            'title' => $title,
            'artist' => $artist,
            'album' => $album,
            'genre' => $genre,
            'release_year' => $release_year,
        ]);

        if ($added) {
            header('Location: index.php');
            exit();
        }

        $errorMessage = 'Unable to add song. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Add Song</title>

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

        .form-card {
            background-color: rgba(0,0,0,0.35);
            border: 1px solid #8b4513;
            border-radius: 8px;
            padding: 20px;
        }

        .form-label {
            color: #fff;
            font-weight: 600;
        }

        .form-control {
            background-color: rgba(255,255,255,0.95);
            border: 1px solid rgba(139,69,19,0.45);
            color: #111;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: rgba(139,69,19,0.75);
            box-shadow: none;
        }

        .btn-primary {
            background-color: #d2b48c;
            border-color: #8b4513;
            color: #111;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #c9a86f;
            color: #111;
        }

        .btn-secondary {
            background-color: rgba(200,200,200,0.95);
            border-color: rgba(150,150,150,0.85);
            color: #111;
            font-weight: 600;
        }
    </style>
</head>
<body>

<video class="video-background" autoplay loop muted>
    <source src="/capybara/Capybara Coffee Time.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<div class="container">

    <h1 class="mb-4">Add New Song</h1>

    <div class="form-card">
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
            </div>

            <div class="mb-3">
                <label for="artist" class="form-label">Artist</label>
                <input type="text" class="form-control" id="artist" name="artist" value="<?= htmlspecialchars($artist) ?>" required>
            </div>

            <div class="mb-3">
                <label for="album" class="form-label">Album</label>
                <input type="text" class="form-control" id="album" name="album" value="<?= htmlspecialchars($album) ?>" required>
            </div>

            <div class="mb-3">
                <label for="genre" class="form-label">Genre</label>
                <input type="text" class="form-control" id="genre" name="genre" value="<?= htmlspecialchars($genre) ?>" required>
            </div>

            <div class="mb-3">
                <label for="release_year" class="form-label">Release Year</label>
                <input type="number" class="form-control" id="release_year" name="release_year" min="1900" max="2099" value="<?= htmlspecialchars($release_year) ?>" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Add Song</button>
            <a href="/capybara/index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>

</div>

</body>
</html>
