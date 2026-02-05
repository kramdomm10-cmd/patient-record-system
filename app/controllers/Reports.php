<?php
class Reports extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            redirect('auth_usr/login');
        }
        $this->reportModel = $this->model('Report');
    }

    public function index() {
        // Fetch LIVE Data
        $data = [
            'total_patients' => $this->reportModel->getTotalPatients(),
            'total_prescriptions' => $this->reportModel->getTotalPrescriptions(),
            'total_labs' => $this->reportModel->getTotalLabs(),
            'insurance_data' => $this->reportModel->getInsuranceBreakdown(),
            'revenue_data' => $this->reportModel->getMonthlyRevenue()
        ];

        $this->view('reports/index', $data);
    }
}