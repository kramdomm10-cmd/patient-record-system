<?php
class Invoice {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function createInvoice($data) {
        $this->db->query('INSERT INTO invoices (patient_id, amount, services_rendered) VALUES (:patient_id, :amount, :services)');
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':services', $data['services']);

        return $this->db->execute();
    }

    public function getInvoicesByPatient($id) {
        $this->db->query('SELECT * FROM invoices WHERE patient_id = :id ORDER BY created_at DESC');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }
}