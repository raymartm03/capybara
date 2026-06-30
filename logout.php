<?php
require_once __DIR__ . '/controllers/Usercontroller.php';
Usercontroller::logout();
header('Location: login.php');
exit();
