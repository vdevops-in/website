<?php
require __DIR__ . '/lib.php';
start();
$c = cfg();
$state = (string)($_GET['state'] ?? ''); $want = (string)($_SESSION['state'] ?? '');
unset($_SESSION['state']);
if ($want === '' || !hash_equals($want, $state)) page('Sign-in failed', '<h2>That sign-in did not work</h2><p class="section-lead">The link expired or was opened twice. <a href="/account/login.php">Try again</a>.</p>');
if (isset($_GET['error'])) go('/account/');
$ch = curl_init($c['token_url']);
curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
    CURLOPT_POSTFIELDS => http_build_query(['client_id' => $c['client_id'], 'client_secret' => $c['client_secret'], 'code' => (string)($_GET['code'] ?? ''), 'redirect_uri' => $c['redirect_uri']])]);
$res = curl_exec($ch); $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
$u = is_string($res) ? json_decode($res, true) : null;
if ($status !== 200 || !is_array($u) || empty($u['sub']) || empty($u['email'])) page('Sign-in failed', '<h2>That sign-in did not work</h2><p class="section-lead">Anubandhan did not confirm it. <a href="/account/login.php">Try again</a>.</p>');
session_regenerate_id(true);
$_SESSION['me'] = ['sub' => (string)$u['sub'], 'email' => (string)$u['email'], 'name' => (string)($u['name'] ?? ''), 'role' => (string)($u['role'] ?? 'member')];
go('/account/');
