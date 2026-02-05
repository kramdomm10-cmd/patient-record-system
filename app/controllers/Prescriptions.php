<?php
class Prescriptions extends Controller
{
    public function __construct()
    {
        $this->prescriptionModel = $this->model('Prescription');
        $this->patientModel = $this->model('Patient');
        // NEW: Load the Allergy Model for CDS
        $this->allergyModel = $this->model('Allergy'); 
    }

    // Feature: E-Prescribing with CDS (Clinical Decision Support)
    public function create($patient_id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'patient_id' => $patient_id,
                'medication_name' => trim($_POST['medication_name']),
                'dosage' => trim($_POST['dosage']),
                'pharmacy_destination' => trim($_POST['pharmacy_destination'])
            ];

            // =========================================================
            // CLINICAL DECISION SUPPORT (CDS) - ALLERGY CHECK
            // =========================================================
            $patientAllergies = $this->allergyModel->getAllergiesByPatient($patient_id);

            foreach($patientAllergies as $allergy) {
                // Check if the prescribed med contains the allergen word (e.g. Amoxicillin triggers Penicillin alert)
                if (stripos($data['medication_name'], $allergy->allergen_name) !== false) {
                    
                    // CDS ALERT TRIGGERED! 
                    $alert_msg = 'CDS ALERT: Patient has a known allergy to ' . strtoupper($allergy->allergen_name) . ' (Reaction: ' . $allergy->reaction_type . '). Prescription Blocked.';
                    flash('rx_danger', $alert_msg, 'alert alert-danger font-weight-bold text-center');
                    
                    // Reload form with error and STOP saving
                    $patient = $this->patientModel->getPatientById($patient_id);
                    $this->view('prescriptions/create', ['patient' => $patient]);
                    return; 
                }
            }
            // =========================================================


            // If no allergies triggered, Save prescription to DB
            if ($this->prescriptionModel->addPrescription($data)) {
                // 1. Get the patient info so we can find their secure Public ID
                $patient = $this->patientModel->getPatientById($patient_id);

                // 2. Redirect to the Dashboard using the Public ID
                redirect('h_882/dashboard/' . $patient->public_id);
            } else {
                die('Error creating prescription');
            }
        } else {
            // Load the view with patient info
            $patient = $this->patientModel->getPatientById($patient_id);
            $data = ['patient' => $patient];
            $this->view('prescriptions/create', $data);
        }
    }
}