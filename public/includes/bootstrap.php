<?php
/*
  MindSync - public storefront
  bootstrap.php: the small "setup" file every public page and api includes first.

  it does 4 things:
    1. starts the session (the guest cart lives in $_SESSION so it survives into register/checkout)
    2. loads the english / bahasa melayu text (lang.php)
    3. makes a csrf token so other websites cant secretly post to our cart api
    4. gives us e() which is just a short name for htmlspecialchars (stops XSS when we echo stuff)

  note for wan: once config/auth_guard.php is merged we can swap the session part for that.
*/

if (session_status() === PHP_SESSION_NONE) {
    // httponly = javascript cant read the cookie, samesite lax = cookie isnt sent on cross site posts
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// english / bahasa melayu text, gives us t('key')
require_once __DIR__ . '/lang.php';

// one token per session, made only the first time
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// escape anything before printing it into html
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// format a number as ringgit, eg 14.9 -> "RM14.90"
function rm($amount)
{
    return 'RM' . number_format((float) $amount, 2);
}

// is someone logged in? (bryan's login is expected to set $_SESSION['user_id'])
function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}
