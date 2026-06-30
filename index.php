<?php
define('APP_RUNNING', true);
require_once __DIR__ . '/controllers/Usercontroller.php';
Usercontroller::requireLogin();
$songs = Usercontroller::listSongs();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Playlist</title>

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
            padding: 30px;
            margin-top: 20px;
        }

        h1 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .table,
        table {
            background-color: transparent;
        }

        .table th,
        .table td {
            background-color: transparent;
            color: #fff;
            font-weight: 600;
            padding: 0.65rem 0.75rem;
            text-shadow: 0 2px 6px rgba(0,0,0,0.9), 0 1px 0 rgba(0,0,0,0.6);
            -webkit-text-stroke: 0.3px rgba(0,0,0,0.6);
            vertical-align: middle;
            border-color: rgba(255,255,255,0.12);
        }

        thead th {
            color: #fff;
            font-size: 0.95rem;
            letter-spacing: 0.03em;
            text-shadow: 0 3px 8px rgba(0,0,0,0.95);
        }

        .table tbody tr:hover td {
            background-color: rgba(0,0,0,0.28);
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

        .btn-warning, .btn-danger {
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/views/display.php'; ?>

</body>
</html>
