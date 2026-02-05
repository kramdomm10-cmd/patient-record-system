<?php
class Visits extends Controller {
    public function __construct() {
        $this->visitModel = $this->model('Visit');
        $this->patientModel = $this->model('Patient');
    }

    public function create($patient_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'patient_id' => $patient_id,
                'blood_pressure' => trim($_POST['blood_pressure']),
                'heart_rate' => trim($_POST['heart_rate']),
                'temperature' => trim($_POST['temperature'])
            ];

            // CALL THE MODEL WE JUST MADE
            if ($this->visitModel->addVisit($data)) {
                // Get patient info for the secure ID
                $patient = $this->patientModel->getPatientById($patient_id);
                
                // Redirect to Dashboard (using Public ID)
                redirect('h_882/dashboard/' . $patient->public_id);
            } else {
                die('Error updating vitals');
            }
        } else {
            // Load Form
            $patient = $this->patientModel->getPatientById($patient_id);
            $data = ['patient' => $patient];
            $this->view('visits/create', $data);
        }
    }
}