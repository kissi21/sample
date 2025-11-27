<?php
header('Content-Type: application/json');
session_start();

include '../config.php';

try {
    $stmt = $conn->query("SELECT 
        s.id, s.firstName, s.lastName, s.email, s.strand, s.year_level, s.enrollment_status, s.voucher_type, s.created_at
    FROM students s 
    ORDER BY s.created_at DESC");
    
    $students = $stmt->fetchAll();
    echo json_encode(['status'=>'success', 'data'=>$students]);
} catch(Exception $e) {
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]);
}
?>
