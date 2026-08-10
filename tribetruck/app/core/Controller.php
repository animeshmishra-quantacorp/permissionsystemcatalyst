<?php
/**
 * Base Controller Class
 * All controllers extend this class
 */

class Controller {
    protected $db;
    protected $data = [];
    
    public function __construct() {
        global $db;
        $this->db = $db;
    }
    
    /**
     * Render a view file
     * @param string $view View name (dot notation for subdirectories)
     * @param array $data Data to pass to view
     */
    protected function render($view, $data = []) {
        extract($data);
        
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            throw new Exception("View not found: {$view}");
        }
    }
    
    /**
     * Render a layout with content
     * @param string $layout Layout name
     * @param string $content Content to render
     * @param array $data Data to pass to layout
     */
    protected function renderLayout($layout, $content, $data = []) {
        extract($data);
        
        $layoutFile = APP_PATH . '/views/layouts/' . $layout . '.php';
        
        if (file_exists($layoutFile)) {
            require_once $layoutFile;
        } else {
            echo $content;
        }
    }
    
    /**
     * Redirect to a URL
     * @param string $url
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Return JSON response
     * @param mixed $data
     * @param int $statusCode
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Check if user is logged in (admin)
     * @return bool
     */
    protected function isAdminLoggedIn() {
        return isset($_SESSION['admin_id']);
    }
    
    /**
     * Check if store user is logged in
     * @return bool
     */
    protected function isStoreUserLoggedIn() {
        return isset($_SESSION['store_user_id']);
    }
    
    /**
     * Require admin authentication
     */
    protected function requireAdmin() {
        if (!$this->isAdminLoggedIn()) {
            $this->redirect(APP_URL . '/admin/login');
        }
    }
    
    /**
     * Require store user authentication
     */
    protected function requireStoreUser() {
        if (!$this->isStoreUserLoggedIn()) {
            $this->redirect(APP_URL . '/store/login');
        }
    }
    
    /**
     * Get POST data
     * @param string|null $key Specific key or null for all
     * @return mixed
     */
    protected function post($key = null) {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : null;
    }
    
    /**
     * Get GET data
     * @param string|null $key Specific key or null for all
     * @return mixed
     */
    protected function get($key = null) {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }
    
    /**
     * Set flash message
     * @param string $type
     * @param string $message
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
    
    /**
     * Get and clear flash message
     * @return array|null
     */
    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
