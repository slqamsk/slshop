<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

unset($_SESSION['user']);
session_regenerate_id(true);
redirect('index.php');