<?php
require __DIR__ . '/lib.php';
start();
if (me()) go('/account/');
$c = cfg();
$_SESSION['state'] = bin2hex(random_bytes(24));
go($c['authorize_url'] . '?' . http_build_query(['client_id' => $c['client_id'], 'redirect_uri' => $c['redirect_uri'], 'state' => $_SESSION['state']]));
