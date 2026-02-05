<?php
// Function to log actions to the database
// USAGE: auditLog($_SESSION['user_id'], 'VIEW_PATIENT', 'Viewed MRN-12345');
function auditLog($user_id, $action, $details){
    $db = new Database(); // Instantiate the Database library directly

    $db->query('INSERT INTO audit_logs (user_id, action_type, details) VALUES (:user_id, :action, :details)');
    $db->bind(':user_id', $user_id);
    $db->bind(':action', $action);
    $db->bind(':details', $details);
    
    $db->execute();
}