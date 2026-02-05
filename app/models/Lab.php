<?php
class Lab {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all lab results for a specific patient
    public function getLabsByPatientId($id) {
        $this->db->query('SELECT * FROM labs WHERE patient_id = :id ORDER BY test_date DESC');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }

    // (Optional) Function to add a new lab result
    public function addLabResult($data) {
        $this->db->query('INSERT INTO labs (patient_id, test_type, test_date, result_summary, image_path) VALUES (:patient_id, :test_type, :test_date, :result_summary, :image_path)');
        
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':test_type', $data['test_type']);
        $this->db->bind(':test_date', $data['test_date']);
        $this->db->bind(':result_summary', $data['result_summary']);
        $this->db->bind(':image_path', $data['image_path']);

        return $this->db->execute();
    }
}