<?php
define('DEFAULT_TIMEZONE', 'Asia/Jakarta'); // set php date functions timezone
define('DEVELOPMENT_MODE', false); // set to false when in production

// return full path of application directory
define('ROOT', str_replace('\\', '/', dirname(__FILE__)) . '/');

// return the application directory name.
define('ROOT_DIR_NAME', basename(ROOT));

define('SITE_NAME', 'Toko Gerabah');

// Set KASIR_SITE_ADDR in production; validate the request host used for local development.
$configured_site_addr = getenv('KASIR_SITE_ADDR');
if (
    $configured_site_addr !== false &&
    filter_var($configured_site_addr, FILTER_VALIDATE_URL) &&
    preg_match('~^https?://~i', $configured_site_addr)
) {
    $site_addr = $configured_site_addr;
} else {
    $site_host = isset($_SERVER['HTTP_HOST'])
        ? $_SERVER['HTTP_HOST']
        : (isset($_SERVER['SERVER_NAME'])
            ? $_SERVER['SERVER_NAME']
            : 'localhost');
    if (!preg_match('/^[A-Za-z0-9.-]+(?::[0-9]{1,5})?$/D', $site_host)) {
        $site_host =
            isset($_SERVER['SERVER_NAME']) && preg_match('/^[A-Za-z0-9.-]+$/D', $_SERVER['SERVER_NAME'])
                ? $_SERVER['SERVER_NAME']
                : 'localhost';
    }
    $site_addr =
        (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') .
        '://' .
        $site_host .
        dirname(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/');
}

//Must end with /
$site_addr = rtrim($site_addr, '/\\') . '/';

// Can Be Set Manually Like "http://localhost/mysite/".
define('SITE_ADDR', $site_addr);

define('APP_ID', '5125fb1c0269d6fa51c02b8346c1c047');

// Application Default Color (Mostly Used By Mobile)
define('META_THEME_COLOR', '#000000');

//Application resource access status
define('AUTHORIZED', 200);
define('UNAUTHORIZED', 401);
define('NOROLE', 404);
define('FORBIDDEN', 403);

// Application Files and Directories
define('IMG_DIR', 'assets/images/');
define('FONTS_DIR', 'assets/fonts/');
define('SITE_FAVICON', IMG_DIR . 'logo.svg');
define('SITE_LOGO', IMG_DIR . 'logo.svg');

define('CSS_DIR', SITE_ADDR . 'assets/css/');
define('JS_DIR', SITE_ADDR . 'assets/js/');

define('APP_DIR', 'app/');
define('SYSTEM_DIR', 'system/');
define('HELPERS_DIR', 'helpers/');
define('LIBS_DIR', 'libs/');
define('LANGS_DIR', 'languages/');
define('MODELS_DIR', APP_DIR . 'models/');
define('CONTROLLERS_DIR', APP_DIR . 'controllers/');
define('VIEWS_DIR', APP_DIR . 'views/');
define('LAYOUTS_DIR', VIEWS_DIR . 'layouts/');
define('PAGES_DIR', VIEWS_DIR . 'partials/');
define('AUDIT_LOGS_DIR', 'logs/');

// File Upload Directories
define('UPLOAD_DIR', 'uploads/');
define('UPLOAD_FILE_DIR', UPLOAD_DIR . 'files/');
define('UPLOAD_IMG_DIR', UPLOAD_DIR . 'photos/');
define('MAX_UPLOAD_FILESIZE', trim(ini_get('upload_max_filesize')));

// First page to see after user login
define('HOME_PAGE', 'Home');
define('DEFAULT_PAGE', 'index'); //Default Controller Class
define('DEFAULT_PAGE_ACTION', 'index'); //Default Controller Action
define('DEFAULT_LAYOUT', LAYOUTS_DIR . 'main_layout.php');
define('DEFAULT_LANGUAGE', 'english'); //Default Language

// Page Meta Information
define('META_AUTHOR', '');
define('META_DESCRIPTION', '');
define('META_KEYWORDS', '');
define('META_VIEWPORT', 'width=device-width, initial-scale=1.0');
define('PAGE_CHARSET', 'UTF-8');

// Email Configuration Default Settings
define('USE_SMTP', false);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_HOST', '');
define('SMTP_PORT', '');

//Default Email Sender Details. Please set this even if you are not using SMTP
define('DEFAULT_EMAIL', '');
define('DEFAULT_EMAIL_ACCOUNT_NAME', '');

// Database Configuration Settings
$database_url_parts = [];
$database_url = getenv('DATABASE_URL');
if (is_string($database_url) && $database_url !== '') {
    $parsed_database_url = parse_url($database_url);
    if (is_array($parsed_database_url) && strtolower($parsed_database_url['scheme'] ?? '') === 'mysql') {
        $database_url_parts = $parsed_database_url;
    }
}

$database_host = getenv('KASIR_DB_HOST');
$database_username = getenv('KASIR_DB_USERNAME');
$database_password = getenv('KASIR_DB_PASSWORD');
$database_name = getenv('KASIR_DB_NAME');
$database_port = getenv('KASIR_DB_PORT');

define(
    'DB_HOST',
    $database_host !== false && $database_host !== ''
        ? $database_host
        : ($database_url_parts['host'] ?? 'localhost')
);
define(
    'DB_USERNAME',
    $database_username !== false && $database_username !== ''
        ? $database_username
        : (isset($database_url_parts['user']) ? rawurldecode($database_url_parts['user']) : 'root')
); // local development fallback; configure a least-privilege account in production
define(
    'DB_PASSWORD',
    $database_password !== false ? $database_password : (isset($database_url_parts['pass']) ? rawurldecode($database_url_parts['pass']) : '')
);
define(
    'DB_NAME',
    $database_name !== false && $database_name !== ''
        ? $database_name
        : (isset($database_url_parts['path']) ? rawurldecode(ltrim($database_url_parts['path'], '/')) : 'db_toko_gerabah')
);
define('DB_TYPE', 'mysql');
define(
    'DB_PORT',
    $database_port !== false && $database_port !== '' ? $database_port : ($database_url_parts['port'] ?? '')
);
define('DB_CHARSET', 'utf8mb4');

define('MAX_RECORD_COUNT', 20); //Default Max Records to Retrieve  per Page
define('ORDER_TYPE', 'DESC'); //Default Order Type

// Active User Profile Details
define('USER_ID', isset($_SESSION[APP_ID . 'user_data']) ? $_SESSION[APP_ID . 'user_data']['id_user'] : null);
define('USER_NAME', isset($_SESSION[APP_ID . 'user_data']) ? $_SESSION[APP_ID . 'user_data']['nama'] : null);
define('USER_EMAIL', isset($_SESSION[APP_ID . 'user_data']) ? $_SESSION[APP_ID . 'user_data']['email'] : null);

define('USER_ROLE', isset($_SESSION[APP_ID . 'user_data']) ? $_SESSION[APP_ID . 'user_data']['role'] : null);
