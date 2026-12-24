<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/db.php';
ex_start_session();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
