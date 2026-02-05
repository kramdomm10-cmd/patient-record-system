<?php
class Invoices extends Controller {
    public function __construct() {
        $this->invoiceModel = $this->model('Invoice');
        $this->patientModel = $this->model('Patient');
    }

    public function create($patient_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $data = [
                'patient_id' => $patient_id,
                'amount' => trim($_POST['amount']),
                'description' => trim($_POST['description'])
            ];

            if ($this->invoiceModel->addInvoice($data)) {
                // === FIX: Secure Redirect ===
                $patient = $this->patientModel->getPatientById($patient_id);
                redirect('h_882/dashboard/' . $patient->public_id);
            } else {
                die('Error creating invoice');
            }
        } else {
            $patient = $this->patientModel->getPatientById($patient_id);
            $data = ['patient' => $patient];
            $this->view('invoices/create', $data);
        }
    }
}