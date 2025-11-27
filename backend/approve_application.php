<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status'=>'error', 'msg'=>'Unauthorized']);
    exit;
}

include '../config.php';

$applicationId = $_POST['applicationId'] ?? 0;
$voucherType = $_POST['voucherType'] ?? 'non-voucher';

if (!$applicationId) {
    echo json_encode(['status'=>'error', 'msg'=>'Invalid application ID']);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE applications SET status='Approved', voucher_type=? WHERE id=?");
    $stmt->execute([$voucherType, $applicationId]);
    
    echo json_encode(['status'=>'success', 'msg'=>'Application approved']);
} catch(Exception $e) {
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]);
}
?>
