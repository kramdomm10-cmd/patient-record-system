<?php
class Allergy {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all allergies for a specific patient
    public function getAllergiesByPatient($patient_id) {
        $this->db->query('SELECT * FROM allergies WHERE patient_id = :patient_id');
        $this->db->bind(':patient_id', $patient_id);
        return $this->db->resultSet();
    }
}