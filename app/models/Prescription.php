<?php
class Prescription {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Create Prescription (Source: 13 - E-Prescribing)
    public function addPrescription($data) {
        $this->db->query('INSERT INTO prescriptions (patient_id, medication_name, dosage, pharmacy_destination) VALUES (:patient_id, :medication_name, :dosage, :pharmacy_destination)');
        
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':medication_name', $data['medication_name']);
        $this->db->bind(':dosage', $data['dosage']);
        $this->db->bind(':pharmacy_destination', $data['pharmacy_destination']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get Prescriptions by Patient
    // Useful for showing history on the Dashboard
    public function getPrescriptionsByPatient($id) {
        $this->db->query('SELECT * FROM prescriptions WHERE patient_id = :id ORDER BY prescribed_date DESC');
        $this->db->bind(':id', $id);

        $results = $this->db->resultSet();

        return $results;
    }
}