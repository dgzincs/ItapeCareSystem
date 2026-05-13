<?php

$appPath = dirname(__DIR__);

/*
|--------------------------------------------------------------------------
| Start PHP Session
|--------------------------------------------------------------------------
|
| Start the native PHP session so $_SESSION is available throughout
| the application for authentication data.
|
*/
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('csrf_token')) {
    /** Gera (ou retorna) o token CSRF da sessão atual */
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    /** Retorna o campo hidden HTML com o token CSRF */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES) . '">';
    }
}

if (!function_exists('session')) {
    /**
     * Simple session helper — gets or sets values in $_SESSION.
     */
    function session(?string $key = null, mixed $value = null): mixed
    {
        if ($key === null) {
            return new class {
                public function get(string $k, mixed $default = null): mixed {
                    return $_SESSION[$k] ?? $default;
                }
                public function set(string $k, mixed $v): void {
                    $_SESSION[$k] = $v;
                }
                public function destroy(): void {
                    $_SESSION = [];
                    session_destroy();
                }
            };
        }
        return $_SESSION[$key] ?? null;
    }
}

/*
|--------------------------------------------------------------------------
| Switch to root path
|--------------------------------------------------------------------------
|
| Point to the application root directory so leaf can accurately
| resolve app paths.
|
*/
chdir($appPath);

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader
| for our application. We just need to utilize it! We'll require it
| into the script here so that we do not have to worry about the
| loading of any our classes "manually". Feels great to relax.
|
*/
require "$appPath/vendor/autoload.php";

/*
|--------------------------------------------------------------------------
| Load application paths
|--------------------------------------------------------------------------
|
| Decline static file requests back to the PHP built-in webserver
|
*/
if (php_sapi_name() === 'cli-server') {
    $path = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

    if (is_string($path) && __FILE__ !== $path && is_file($path)) {
        return false;
    }

    unset($path);
}

/*
|--------------------------------------------------------------------------
| Bring in (env)
|--------------------------------------------------------------------------
|
| Load our environment variables into our application context
|
*/
\Leaf\Core::loadApplicationEnv($appPath);

/*
|--------------------------------------------------------------------------
| Run your Leaf MVC application
|--------------------------------------------------------------------------
|
| This line brings in all your routes and starts your application
|
*/
\Leaf\Core::runApplication();
