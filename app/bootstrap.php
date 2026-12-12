<?php
declare(strict_types=1);

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

$GLOBALS['app_config'] = require APP_ROOT . '/app/config/app.php';

require_once APP_ROOT . '/app/helpers/escape.php';
require_once APP_ROOT . '/app/helpers/language.php';
require_once APP_ROOT . '/app/helpers/url.php';
require_once APP_ROOT . '/app/helpers/seo.php';
require_once APP_ROOT . '/app/helpers/security.php';
require_once APP_ROOT . '/app/includes/layout.php';
require_once APP_ROOT . '/app/pages/home.php';
require_once APP_ROOT . '/app/pages/internal.php';

send_security_headers();
