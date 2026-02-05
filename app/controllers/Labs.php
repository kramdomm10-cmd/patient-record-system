<?php
class Labs extends Controller {
    public function __construct() {
        // 1. Load the Lab Model
        $this->labModel = $this->model('Lab'); 
        // 2. Load the Patient Model (for the header info)
        $this->patientModel = $this->model('Patient');
    }

    // RENAMED from 'view' to 'results' to fix the Fatal Error
    public function results($patient_id) {
        // 1. LOAD PATIENT MODEL (If not already loaded in __construct)
        $patientModel = $this->model('Patient');
        
        // 2. GET PATIENT DETAILS (We need the public_id)
        $patient = $patientModel->getPatientById($patient_id);
        
        if(!$patient) {
            die('Patient not found');
        }

        // 3. Get Lab Results (Existing logic)
        $results = $this->labModel->getLabsByPatientId($patient_id);

        $data = [
            'results' => $results,
            'patient' => $patient  // <--- PASS THE FULL PATIENT INFO
        ];

        $this->view('labs/view', $data);
    }

    public function add($patient_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'patient_id' => $patient_id,
                'test_type' => trim($_POST['test_type']),
                'test_date' => trim($_POST['test_date']),
                'result_summary' => trim($_POST['result_summary']),
                'image_path' => '' 
            ];

            // ---------------------------------------------------------
            // 1. ROBUST FILE UPLOAD LOGIC
            // ---------------------------------------------------------
            if (!empty($_FILES['lab_image']['name'])) {
                $file_name = $_FILES['lab_image']['name'];
                $file_tmp = $_FILES['lab_image']['tmp_name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // A. Define the Target Directory
                $target_dir = '../public/uploads/labs/';
                
                // B. Create Folder if it doesn't exist (Fixes the issue)
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                // C. Generate Unique Name & Save
                $new_name = 'lab_' . $patient_id . '_' . uniqid() . '.' . $file_ext;
                $target_file = $target_dir . $new_name;
                
                // D. Move the file
                if(move_uploaded_file($file_tmp, $target_file)){
                    // Save the relative path for the database (e.g. "uploads/labs/pic.jpg")
                    $data['image_path'] = 'uploads/labs/' . $new_name; 
                }
            }
            // ---------------------------------------------------------

            if ($this->labModel->addLabResult($data)) {
                $patient = $this->patientModel->getPatientById($patient_id);
                // Redirect using the Secure Link
                redirect('h_882/dashboard/' . $patient->public_id);
            } else {
                die('Error saving result');
            }

        } else {
            $patient = $this->patientModel->getPatientById($patient_id);
            $data = ['patient' => $patient];
            $this->view('labs/add', $data);
        }
    }
}