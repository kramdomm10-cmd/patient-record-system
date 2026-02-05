<?php
/*
 * App Core Class
 * Creates URL & loads core controller
 * URL FORMAT - /controller/method/params
 */
class Core {
    protected $currentController = 'Patients'; // Default to 'Patients'
    protected $currentMethod = 'index';        // Default method
    protected $params = [];

    public function __construct(){
        $url = $this->getUrl();

        // ============================================================
        // 1. SECURITY: SECRET ROUTING MAP
        // ============================================================
        
        // This list translates "Browser Codes" -> "Real Files"
        $routes = [
            // Patient Module
            'h_882'    => 'Patients',
            
            // Clinical Modules (NEW MASKS)
            'rx_doc'   => 'Prescriptions',  // Mask for Prescriptions
            'lab_res'  => 'Labs',           // Mask for Lab Results
            'apt_sch'  => 'Appointments',   // Mask for Appointments
            'fin_bill' => 'Invoices',       // Mask for Billing
            'trg_flow' => 'Visits',         // Mask for Triage/Vitals
            
            // Admin/Auth
            'sys_log'  => 'Admin',
            'auth_usr' => 'Users',
            'rep_gen'  => 'Reports'
        ];

        // CHECK 1: Did they use a secret code?
        if(!empty($url) && array_key_exists($url[0], $routes)){
            $this->currentController = $routes[$url[0]];
            unset($url[0]);
        }
        // CHECK 2: Block direct access to the real names
        elseif(!empty($url) && in_array(ucwords($url[0]), $routes)){
             die('<h1>403 Forbidden</h1><p>Access Denied. Please use the secure system link.</p>');
        }
        // CHECK 3: Standard Fallback
        elseif(!empty($url) && file_exists('../app/controllers/' . ucwords($url[0]) . '.php')){
            $this->currentController = ucwords($url[0]);
            unset($url[0]);
        }

        // ============================================================
        // END SECURITY ROUTING
        // ============================================================

        require_once '../app/controllers/' . $this->currentController . '.php';
        $this->currentController = new $this->currentController;

        if(isset($url[1])){
            if(method_exists($this->currentController, $url[1])){
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl(){
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}