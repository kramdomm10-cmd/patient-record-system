<?php
class Admin extends Controller {
    public function __construct() {
        // Security Check: Only allow logged-in users to see logs
        if (!isset($_SESSION['user_id'])) {
            redirect('auth_usr/login');
        }
        
        // Load the Audit model
        $this->auditModel = $this->model('Audit');
    }

    public function index() {
        // 1. PAGINATION CONFIGURATION
        $logs_per_page = 10; 

        // 2. GET CURRENT PAGE
        $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        // 2.5 CRITICAL FIX: SAFETY LOCK
        // If the user tries to go to page 0 or a negative number, force it back to page 1.
        if ($current_page < 1) {
            $current_page = 1;
        }

        // 3. CALCULATE THE OFFSET (Now guaranteed to be 0 or higher)
        $offset = ($current_page - 1) * $logs_per_page;

        // 4. FETCH DATA FROM MODEL
        $logs = $this->auditModel->getLogsPaginated($logs_per_page, $offset);
        $total_logs = $this->auditModel->getTotalLogsCount();

        // 5. CALCULATE TOTAL PAGES
        $total_pages = ceil($total_logs / $logs_per_page);

        // 6. SEND DATA TO THE VIEW
        $data = [
            'logs' => $logs,
            'current_page' => $current_page, 
            'total_pages' => $total_pages    
        ];

        $this->view('admin/logs', $data);
    }
}