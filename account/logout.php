<?php
require __DIR__ . '/lib.php';
start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { $_SESSION = []; session_regenerate_id(true); }
go('/account/');
