<?php
class Audit {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Log an action (Source: 24 - Audit Logs)
    public function log($user_id, $action, $details) {
        $this->db->query('INSERT INTO audit_logs (user_id, action_type, details) VALUES (:user_id, :action, :details)');
        
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':action', $action);
        $this->db->bind(':details', $details);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function getLogs() {
        $this->db->query('SELECT audit_logs.*, patients.mrn 
                          FROM audit_logs 
                          LEFT JOIN patients ON audit_logs.details LIKE CONCAT("%", patients.mrn, "%") 
                          ORDER BY audit_logs.timestamp DESC');
        return $this->db->resultSet();
    }

    // Get TOTAL count of all logs
    public function getTotalLogsCount() {
        $this->db->query('SELECT COUNT(*) as total FROM audit_logs');
        return $this->db->single()->total;
    }

    // Get a specific page of logs (LIMIT and OFFSET)
    public function getLogsPaginated($limit, $offset) {
        $this->db->query('SELECT * FROM audit_logs ORDER BY timestamp DESC LIMIT :limit OFFSET :offset');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}