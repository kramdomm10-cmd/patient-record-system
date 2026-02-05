<?php
class Patient {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Register User (Source: 11 - Patient Registration)
    // Stores demographics and insurance info
    public function register($data) {
        // Generate a random unique ID
        $public_id = uniqid(true); 

        $this->db->query('INSERT INTO patients (mrn, public_id, first_name, last_name, dob, insurance_provider, encrypted_data) VALUES (:mrn, :public_id, :first_name, :last_name, :dob, :insurance_provider, :encrypted_data)');
        
        $this->db->bind(':mrn', $data['mrn']);
        $this->db->bind(':public_id', $public_id); // Bind the new ID
        $this->db->bind(':first_name', $data['first_name']);
        $this->db->bind(':last_name', $data['last_name']);
        $this->db->bind(':dob', $data['dob']);
        $this->db->bind(':insurance_provider', $data['insurance_provider']);
        $this->db->bind(':encrypted_data', $data['encrypted_data']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Find Patient by ID (Source: 12 - Clinical Dashboard)
    // Used to populate the dashboard view
    public function getPatientById($id) {
        $this->db->query('SELECT * FROM patients WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();

        return $row;
    }

    public function getPatients() {
        // Query: Select Patient info AND the LATEST Vitals (using a Subquery)
        $this->db->query("
            SELECT patients.*, 
                   visits.blood_pressure, 
                   visits.heart_rate, 
                   visits.temperature,
                   visits.visit_date as last_vital_date
            FROM patients
            LEFT JOIN visits ON visits.patient_id = patients.id 
            AND visits.id = (
                SELECT MAX(id) FROM visits WHERE visits.patient_id = patients.id
            )
            ORDER BY patients.created_at DESC
        ");

        return $this->db->resultSet();
    }

    // Check if MRN exists (Prevents duplicates)
    public function findPatientByMrn($mrn) {
        $this->db->query('SELECT * FROM patients WHERE mrn = :mrn');
        $this->db->bind(':mrn', $mrn);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    // SIMULATED API CALL: Check if insurance is active
    // In a real app, this would use curl() to hit a remote server.
    public function checkInsuranceEligibility($provider, $mrn) {
        // Mock Response: 80% chance of being "Active"
        $status = (rand(1, 10) > 2) ? 'ACTIVE' : 'EXPIRED';
        
        if($provider == 'Self-Pay') {
            return 'N/A';
        }

        return $status;
    }

    // Find Patient by Public UUID (Secure)
    public function getPatientByPublicId($public_id) {
        $this->db->query('SELECT * FROM patients WHERE public_id = :public_id');
        $this->db->bind(':public_id', $public_id);
        return $this->db->single();
    }
}