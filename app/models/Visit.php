<?php
class Visit {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Function to add new vitals
    public function addVisit($data) {
        $this->db->query('INSERT INTO visits (patient_id, blood_pressure, heart_rate, temperature) VALUES (:patient_id, :bp, :hr, :temp)');
        
        // Bind values
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':bp', $data['blood_pressure']);
        $this->db->bind(':hr', $data['heart_rate']);
        $this->db->bind(':temp', $data['temperature']);

        // Execute
        return $this->db->execute();
    }

    // (Optional) Get previous vitals for history
    public function getVisitsByPatient($id) {
        $this->db->query('SELECT * FROM visits WHERE patient_id = :id ORDER BY visit_date DESC');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }
}