<?php
function audit_log($conn, $user_id, $action, $entity_type, $entity_id, $details = "") {

    $ip = $_SERVER['REMOTE_ADDR'];

    // Escape all values (your DB class supports escape())
    $user_id     = $conn->escape($user_id);
    $action      = $conn->escape($action);
    $entity_type = $conn->escape($entity_type);
    $entity_id   = $conn->escape($entity_id);
    $details     = $conn->escape($details);
    $ip          = $conn->escape($ip);

    // Insert audit log
    $query = "
        INSERT INTO audit_log (user_id, action, entity_type, entity_id, details, ip_address)
        VALUES ('{$user_id}', '{$action}', '{$entity_type}', '{$entity_id}', '{$details}', '{$ip}')
    ";

    return $conn->query($query);
}
?>
