<?php
class User
{
    public static function findByUsername(string $username): ?array
    {
        $conn = db_connect();
        $sql = 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1';
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 0) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_result($stmt, $id, $user, $password);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return [
            'id' => $id,
            'username' => $user,
            'password' => $password,
        ];
    }
}
