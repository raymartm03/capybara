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
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $album = trim($_POST['album'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $release_year = trim($_POST['release_year'] ?? '');

    if ($title === '' || $artist === '' || $album === '' || $genre === '' || $release_year === '') {
        $errorMessage = 'Please fill in all fields.';
    } else {
        $updated = Usercontroller::updateSong($id, [
            'title' => $title,
            'artist' => $artist,
            'album' => $album,
            'genre' => $genre,
            'release_year' => $release_year,
        ]);

        if ($updated) {
            header('Location: index.php');
            exit();
        }

        $errorMessage = 'Unable to update song. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Edit Song</title>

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
            max-width: 760px;
        }

        h1 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-card {
            background-color: rgba(0,0,0,0.36);
            border: 1px solid rgba(139,69,19,0.6);
            border-radius: 8px;
            padding: 20px;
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

        .btn-warning {
            background-color: #ffcf33;
            border-color: #ff8c00;
            color: #111;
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
        }

        .mb-3 { margin-bottom: 1rem; }
    </style>
</head>
<body>

<video class="video-background" autoplay loop muted>
    <source src="/capybara/Capybara Coffee Time.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<div class="container">

    <h1>Edit Song</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="form-card">
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($song['id'], ENT_QUOTES) ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($song['title'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="artist" class="form-label">Artist</label>
                        <input type="text" class="form-control" id="artist" name="artist" value="<?= htmlspecialchars($song['artist'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="album" class="form-label">Album</label>
                        <input type="text" class="form-control" id="album" name="album" value="<?= htmlspecialchars($song['album'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">Genre</label>
                        <input type="text" class="form-control" id="genre" name="genre" value="<?= htmlspecialchars($song['genre'], ENT_QUOTES) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="release_year" class="form-label">Release Year</label>
                        <input type="number" class="form-control" id="release_year" name="release_year" min="1900" max="2099" value="<?= htmlspecialchars($song['release_year'], ENT_QUOTES) ?>" required>
                    </div>

                    <button type="submit" class="btn btn-warning mb-2">Update Song</button>
                    <a href="/capybara/index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>

        </div>
    </div>

</div>

</body>
</html>
