<?php
/**
 * TribeTruck - Core Application Bootstrap
 * Main entry point for the MVC framework
 */

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

// Autoloader
spl_autoload_register(function ($class) {
    $paths = [
        APP_PATH . '/core/',
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
        APP_PATH . '/helpers/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load configuration
require_once APP_PATH . '/config/config.php';
require_once APP_PATH . '/config/database.php';

// Start session
session_start();

// Initialize database
$database = new Database();
$db = $database->connect();

// Initialize router
$router = new Router();

// Load helpers
require_once APP_PATH . '/helpers/functions.php';

// Dispatch request
$router->dispatch();
