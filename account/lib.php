<?php
// vdevops sign-in through Anubandhan (anubandhan.com is the one account for mentoring).
// Settings live in vdevops-config.php, outside public_html and outside this public repo.
declare(strict_types=1);

function cfg(): array
{
    static $c = null;
    if ($c !== null) return $c;
    $d = __DIR__; $f = '';
    for ($i = 0; $i < 6; $i++) { $d = dirname($d); if (is_file("$d/vdevops-config.php")) { $f = "$d/vdevops-config.php"; break; } }
    if ($f === '') { http_response_code(500); exit('Sign-in is not set up yet.'); }
    return $c = require $f;
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function go(string $to): void { header("Location: $to"); exit; }
function start(): void
{
    cfg();
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    header("Content-Security-Policy: default-src 'self'; script-src 'none'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
    session_name('vdsid');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/account/', 'secure' => cfg()['secure_cookie'] ?? true, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
    if (isset($_SESSION['seen']) && time() - $_SESSION['seen'] > 7 * 86400) { $_SESSION = []; session_regenerate_id(true); }
    $_SESSION['seen'] = time();
}
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function me(): ?array { return $_SESSION['me'] ?? null; }
function page(string $title, string $body): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>' . h($title) . ' · vdevops</title><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="stylesheet" href="/styles.css"></head><body>'
        . '<header class="site-header"><div class="wrap nav"><a class="brand" href="/" aria-label="vdevops home"><img class="mark" src="/favicon.svg" alt="" width="32" height="32"><span><em>v</em>devops</span></a><nav aria-label="Main"><a href="/#audit">AWS audit</a><a href="/#mentoring">Mentoring</a><a href="/#companies">Hire</a></nav></div></header>'
        . '<main><section class="section"><div class="wrap">' . $body . '</div></section></main>'
        . '<footer class="site-footer"><div class="wrap foot"><span>© ' . date('Y') . ' vdevops</span><span>Website by <a href="https://6digital.in">6digital.in</a></span></div></footer></body></html>';
    exit;
}
