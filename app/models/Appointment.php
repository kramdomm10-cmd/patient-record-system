<?php
class Appointment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addAppointment($data) {
        $this->db->query('INSERT INTO appointments (patient_id, doctor_name, appointment_date, reason) VALUES (:patient_id, :doctor_name, :appointment_date, :reason)');
        
        $this->db->bind(':patient_id', $data['patient_id']);
        $this->db->bind(':doctor_name', $data['doctor_name']);
        $this->db->bind(':appointment_date', $data['appointment_date']);
        $this->db->bind(':reason', $data['reason']);

        return $this->db->execute();
    }

    public function getAppointmentsByPatient($id) {
        $this->db->query('SELECT * FROM appointments WHERE patient_id = :id ORDER BY appointment_date ASC');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }
}