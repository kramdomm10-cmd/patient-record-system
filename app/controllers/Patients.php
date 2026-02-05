<?php
class Patients extends Controller
{
    public function __construct()
    {
        $this->patientModel = $this->model('Patient');
        $this->auditModel = $this->model('Audit');
        $this->visitModel = $this->model('Visit');
        // ADD THIS LINE:
        $this->prescriptionModel = $this->model('Prescription');
    }

    public function index()
    {
        // 1. Get all patients from the Model
        $patients = $this->patientModel->getPatients();

        $data = [
            'patients' => $patients
        ];

        // 2. Load the "Index" view (The Patient List)
        $this->view('patients/index', $data);
    }

    // Feature: Clinical Dashboard 
    // Summary view of vitals and history
    public function dashboard($public_id)
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('auth_usr/login');
        }

        $patient = $this->patientModel->getPatientByPublicId($public_id);

        if (!$patient) {
            die('Patient not found or invalid ID.');
        }

        $this->auditModel->log($_SESSION['user_id'], 'VIEW_DASHBOARD', "Viewed MRN: $patient->mrn");

        // --- MISSING LINE WAS HERE ---
        // We must FETCH the visits before we can pass them
        $visits = $this->visitModel->getVisitsByPatient($patient->id);
        // -----------------------------
        $prescriptions = $this->prescriptionModel->getPrescriptionsByPatient($patient->id);

        $data = [
            'patient' => $patient,
            'visits' => $visits,
            'prescriptions' => $prescriptions // <--- Pass them to the view
        ];

        $this->view('patients/dashboard', $data);
    }


    // Feature: Patient Registration 
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'mrn' => trim($_POST['mrn']),
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'dob' => trim($_POST['dob']),
                'insurance_provider' => trim($_POST['insurance_provider']),
                'encrypted_data' => 'encrypted_placeholder'
            ];

            // 1. CHECK FOR DUPLICATE MRN
            if ($this->patientModel->findPatientByMrn($data['mrn'])) {
                // If MRN exists, show error and reload form
                flash('register_danger', 'That MRN is already taken. Please assign a new one.', 'alert alert-danger');
                $this->view('patients/register', $data);
            }
            // 2. IF NO DUPLICATE, PROCEED
            elseif ($this->patientModel->register($data)) {
                flash('register_success', 'Patient Registered Successfully');
                redirect('h_882/index'); // <--- Updated to use the Masked Link
            } else {
                die('Registration Failed');
            }
        } else {
            // Load Form (GET Request)
            $data = [
                'mrn' => '',
                'first_name' => '',
                'last_name' => '',
                'dob' => '',
                'insurance_provider' => ''
            ];
            $this->view('patients/register', $data);
        }
    }
}
