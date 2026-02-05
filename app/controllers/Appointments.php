<?php
class Appointments extends Controller {
    public function __construct() {
        $this->appointmentModel = $this->model('Appointment');
        $this->patientModel = $this->model('Patient');
    }

    public function create($patient_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'patient_id' => $patient_id,
                'doctor_name' => trim($_POST['doctor_name']),
                'appointment_date' => trim($_POST['appointment_date']),
                'reason' => trim($_POST['reason'])
            ];

            if ($this->appointmentModel->addAppointment($data)) {
                // === FIX: Get Patient Details to find Public ID ===
                $patient = $this->patientModel->getPatientById($patient_id);
                // === FIX: Redirect to Secure Dashboard ===
                redirect('h_882/dashboard/' . $patient->public_id);
            } else {
                die('Error scheduling appointment');
            }
        } else {
            $patient = $this->patientModel->getPatientById($patient_id);
            $data = ['patient' => $patient];
            $this->view('appointments/create', $data);
        }
    }
}