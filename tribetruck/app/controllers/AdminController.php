<?php
/**
 * Admin Controller
 * Handles admin portal functionality
 */

class AdminController extends Controller {
    
    /**
     * Show admin login page
     */
    public function login() {
        if ($this->isAdminLoggedIn()) {
            $this->redirect(APP_URL . '/admin/dashboard');
        }
        
        $this->render('admin.auth.login', [
            'title' => 'Admin Login - TribeTruck',
            'error' => null
        ]);
    }
    
    /**
     * Process admin login
     */
    public function authenticate() {
        if ($this->isAdminLoggedIn()) {
            $this->redirect(APP_URL . '/admin/dashboard');
        }
        
        $username = $this->post('username');
        $password = $this->post('password');
        
        if (empty($username) || empty($password)) {
            $this->render('admin.auth.login', [
                'title' => 'Admin Login - TribeTruck',
                'error' => 'Please enter username and password'
            ]);
            return;
        }
        
        $adminModel = new Admin();
        $admin = $adminModel->validateCredentials($username, $password);
        
        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            
            logActivity('admin', $admin['id'], 'login', 'Admin logged in');
            
            $this->redirect(APP_URL . '/admin/dashboard');
        } else {
            $this->render('admin.auth.login', [
                'title' => 'Admin Login - TribeTruck',
                'error' => 'Invalid username or password'
            ]);
        }
    }
    
    /**
     * Show admin dashboard
     */
    public function dashboard() {
        $this->requireAdmin();
        
        $storeModel = new Store();
        $pendingStores = $storeModel->getPending();
        $totalStores = $storeModel->count();
        $activeStores = $storeModel->count("is_active = 1 AND approval_status = 'approved'");
        
        $this->render('admin.dashboard', [
            'title' => 'Dashboard - TribeTruck Admin',
            'pendingStores' => $pendingStores,
            'totalStores' => $totalStores,
            'activeStores' => $activeStores
        ]);
    }
    
    /**
     * List all stores
     */
    public function stores() {
        $this->requireAdmin();
        
        $storeModel = new Store();
        $stores = $storeModel->getAllWithAdmin();
        
        $this->render('admin.stores.index', [
            'title' => 'Manage Stores - TribeTruck Admin',
            'stores' => $stores
        ]);
    }
    
    /**
     * Show store registration form
     */
    public function registerStore() {
        $this->requireAdmin();
        
        // Get currencies for dropdown
        $currencies = $this->db->query("SELECT * FROM currencies WHERE is_active = 1 ORDER BY name");
        
        $this->render('admin.stores.register', [
            'title' => 'Register New Store - TribeTruck Admin',
            'currencies' => $currencies,
            'error' => null,
            'success' => null
        ]);
    }
    
    /**
     * Process store registration
     */
    public function createStore() {
        $this->requireAdmin();
        
        $data = $this->post();
        
        // Validation
        $errors = [];
        if (empty($data['store_name'])) $errors[] = 'Store name is required';
        if (empty($data['address_line1'])) $errors[] = 'Address is required';
        if (empty($data['city'])) $errors[] = 'City is required';
        if (empty($data['country'])) $errors[] = 'Country is required';
        if (empty($data['currency_id'])) $errors[] = 'Currency is required';
        
        if (!empty($errors)) {
            $currencies = $this->db->query("SELECT * FROM currencies WHERE is_active = 1 ORDER BY name");
            $this->render('admin.stores.register', [
                'title' => 'Register New Store - TribeTruck Admin',
                'currencies' => $currencies,
                'error' => implode('<br>', $errors),
                'success' => null,
                'data' => $data
            ]);
            return;
        }
        
        // Set admin_id from session
        $data['admin_id'] = $_SESSION['admin_id'];
        $data['tax_rate'] = $data['tax_rate'] ?? null;
        $data['service_charge_rate'] = $data['service_charge_rate'] ?? 0;
        $data['approval_status'] = 'approved';
        $data['is_active'] = 1;
        
        $storeModel = new Store();
        $storeId = $storeModel->create($data);
        
        if ($storeId) {
            // Create default store user (owner)
            if (!empty($data['owner_email'])) {
                $storeUserModel = new StoreUser();
                $password = generateToken(10); // Random password
                $storeUserModel->create([
                    'store_id' => $storeId,
                    'username' => preg_replace('/[^a-z0-9]/', '', strtolower($data['store_name'])),
                    'email' => $data['owner_email'],
                    'password' => $password,
                    'full_name' => $data['store_name'] . ' Owner',
                    'role' => 'owner'
                ]);
                // In production, email this password to the owner
            }
            
            logActivity('admin', $_SESSION['admin_id'], 'store_created', "Created store ID: {$storeId}");
            
            $this->setFlash('success', 'Store registered successfully!');
            $this->redirect(APP_URL . '/admin/stores');
        } else {
            $currencies = $this->db->query("SELECT * FROM currencies WHERE is_active = 1 ORDER BY name");
            $this->render('admin.stores.register', [
                'title' => 'Register New Store - TribeTruck Admin',
                'currencies' => $currencies,
                'error' => 'Failed to create store. Please try again.',
                'success' => null,
                'data' => $data
            ]);
        }
    }
    
    /**
     * Approve a store
     */
    public function approveStore($id) {
        $this->requireAdmin();
        
        $storeModel = new Store();
        if ($storeModel->approve($id)) {
            logActivity('admin', $_SESSION['admin_id'], 'store_approved', "Approved store ID: {$id}");
            $this->setFlash('success', 'Store approved successfully!');
        } else {
            $this->setFlash('error', 'Failed to approve store.');
        }
        
        $this->redirect(APP_URL . '/admin/stores');
    }
    
    /**
     * Reject a store
     */
    public function rejectStore($id) {
        $this->requireAdmin();
        
        $storeModel = new Store();
        if ($storeModel->reject($id)) {
            logActivity('admin', $_SESSION['admin_id'], 'store_rejected', "Rejected store ID: {$id}");
            $this->setFlash('success', 'Store rejected.');
        } else {
            $this->setFlash('error', 'Failed to reject store.');
        }
        
        $this->redirect(APP_URL . '/admin/stores');
    }
    
    /**
     * Logout
     */
    public function logout() {
        logActivity('admin', $_SESSION['admin_id'] ?? null, 'logout', 'Admin logged out');
        
        session_unset();
        session_destroy();
        
        $this->redirect(APP_URL . '/admin/login');
    }
}
