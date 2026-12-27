<?php
require __DIR__ . '/lib.php';
start();
$u = me();
if (!$u) page('Sign in', '<h2>Sign in</h2><p class="section-lead">vdevops mentoring runs on Anubandhan, so you use one account for both sites.</p>'
    . '<div class="cta-row"><a class="btn" href="/account/login.php">Sign in with Anubandhan</a><a class="btn btn-ghost" href="https://anubandhan.com/members/request.php?from=vdevops">New here? Ask to join</a></div>');
page('Your account', '<h2>Hello, ' . h($u['name'] ?: $u['email']) . '</h2><p class="section-lead">You are signed in with your Anubandhan account, ' . h($u['email']) . '.</p>'
    . '<div class="cards"><article class="card"><h3>Your mentoring</h3><p>Sessions, your mentor and your profile are on Anubandhan.</p><a class="btn" href="https://anubandhan.com/members/">Open Anubandhan</a></article></div>'
    . '<form method="post" action="/account/logout.php" style="margin-top:24px"><input type="hidden" name="csrf" value="' . h(csrf()) . '"><button class="btn btn-ghost">Sign out of vdevops</button></form>');
