<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

session_destroy();
header('Location: index.php');
exit;
