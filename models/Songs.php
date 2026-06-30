<?php
class Song
{
    public static function all(): array
    {
        $conn = db_connect();
        $sql = 'SELECT id, title, artist, album, genre, release_year FROM songs ORDER BY id';
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            mysqli_close($conn);
            return [];
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        mysqli_free_result($result);
        mysqli_close($conn);
        return $rows;
    }

    public static function find(int $id): ?array
    {
        $conn = db_connect();
        $sql = 'SELECT id, title, artist, album, genre, release_year FROM songs WHERE id = ? LIMIT 1';
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 0) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_result($stmt, $song_id, $title, $artist, $album, $genre, $release_year);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return [
            'id' => $song_id,
            'title' => $title,
            'artist' => $artist,
            'album' => $album,
            'genre' => $genre,
            'release_year' => $release_year,
        ];
    }

    public static function create(array $data): bool
    {
        $conn = db_connect();

        $title = trim($data['title'] ?? '');
        $artist = trim($data['artist'] ?? '');
        $album = trim($data['album'] ?? '');
        $genre = trim($data['genre'] ?? '');
        $release_year = intval($data['release_year'] ?? 0);

        $maxResult = mysqli_query($conn, 'SELECT MAX(id) AS max_id FROM songs');
        $row = mysqli_fetch_assoc($maxResult);
        $newId = intval($row['max_id']) + 1;
        mysqli_free_result($maxResult);

        $sql = 'INSERT INTO songs (id, title, artist, album, genre, release_year) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'issssi', $newId, $title, $artist, $album, $genre, $release_year);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $success;
    }

    public static function update(int $id, array $data): bool
    {
        $conn = db_connect();

        $title = trim($data['title'] ?? '');
        $artist = trim($data['artist'] ?? '');
        $album = trim($data['album'] ?? '');
        $genre = trim($data['genre'] ?? '');
        $release_year = intval($data['release_year'] ?? 0);

        $sql = 'UPDATE songs SET title = ?, artist = ?, album = ?, genre = ?, release_year = ? WHERE id = ?';
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'ssssii', $title, $artist, $album, $genre, $release_year, $id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $success;
    }

    public static function delete(int $id): bool
    {
        $conn = db_connect();
        $sql = 'DELETE FROM songs WHERE id = ?';
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $success;
    }
}
