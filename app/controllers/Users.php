<?php
class Users extends Controller {
    public function __construct() {
        // Load User Model (We will create this later if needed)
        // $this->userModel = $this->model('User');
    }

    public function login() {
        // Check for POST (Form Submission)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process Login
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => ''
            ];

            // Dummy Login Logic for now
            if($data['email'] == 'markangelovdomingo10@gmail.com' && $data['password'] == '123456'){
                // Create Session
                $_SESSION['user_id'] = 1;
                $_SESSION['user_email'] = $data['email'];
                $_SESSION['user_name'] = 'Dr. Admin';
                
                // === SECURITY FIX: USE THE SECRET CODE (h_882) ===
                // Old: redirect('patients/dashboard/1'); -> BLOCKED
                // New: redirect('h_882/dashboard/1');   -> ALLOWED
                redirect('h_882/index'); 
            } else {
                $data['password_err'] = 'Incorrect password';
                // Load the view using the REAL FOLDER NAME ('users')
                $this->view('users/login', $data);
            }

        } else {
            // Load Form (GET Request)
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => ''
            ];

            // Load the view using the REAL FOLDER NAME ('users')
            $this->view('users/login', $data);
        }
    }

    public function logout(){
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        session_destroy();
        
        // === SECURITY FIX: USE THE SECRET CODE (auth_usr) ===
        redirect('auth_usr/login');
    }
}