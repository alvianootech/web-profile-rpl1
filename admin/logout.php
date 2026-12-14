<?php
// admin/logout.php - hanya menerima POST bertoken CSRF
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    redirect('index.php');
}

destroy_session();
redirect('login.php');
