<?php
if (!defined('APP_RUNNING')) {
    exit;
}
?>

<video class="video-background" autoplay loop muted>
    <source src="/capybara/Capybara Coffee Time.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

<div class="container">

    <h1>My Playlist</h1>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/capybara/add.php" class="btn btn-primary">Add Song</a>
        <a href="/capybara/logout.php" class="btn btn-secondary">Logout</a>
    </div>

    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Artist</th>
                <th>Album</th>
                <th>Genre</th>
                <th>Release Year</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($songs as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['artist']) ?></td>
                    <td><?= htmlspecialchars($row['album']) ?></td>
                    <td><?= htmlspecialchars($row['genre']) ?></td>
                    <td><?= htmlspecialchars($row['release_year']) ?></td>
                    <td>
                        <a href="/capybara/edit.php?id=<?= urlencode($row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/capybara/delete.php?id=<?= urlencode($row['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
