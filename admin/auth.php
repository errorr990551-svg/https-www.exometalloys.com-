<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/db.php';
ex_start_session();

function ex_require_admin(): void
{
    if (empty($_SESSION['ex_admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
