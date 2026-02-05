<?php
class Report {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // 1. Get REAL Total Patients
    public function getTotalPatients() {
        $this->db->query('SELECT COUNT(*) as total FROM patients');
        return $this->db->single()->total;
    }

    // 2. Get REAL Total E-Prescriptions
    public function getTotalPrescriptions() {
        $this->db->query('SELECT COUNT(*) as total FROM prescriptions');
        return $this->db->single()->total;
    }

    // 3. Get REAL Total Lab Orders
    public function getTotalLabs() {
        $this->db->query('SELECT COUNT(*) as total FROM lab_results');
        return $this->db->single()->total;
    }

    // 4. Get REAL Insurance Breakdown for Pie Chart
    public function getInsuranceBreakdown() {
        $this->db->query('SELECT insurance_provider, COUNT(id) as count FROM patients GROUP BY insurance_provider');
        return $this->db->resultSet();
    }

    // 5. Get REAL Monthly Revenue from Invoices
    public function getMonthlyRevenue() {
        // Groups invoice amounts by Month (Jan, Feb, etc.)
        $this->db->query("
            SELECT DATE_FORMAT(created_at, '%b') as month, SUM(amount) as revenue 
            FROM invoices 
            GROUP BY DATE_FORMAT(created_at, '%b'), MONTH(created_at) 
            ORDER BY MONTH(created_at)
        ");
        return $this->db->resultSet();
    }
}