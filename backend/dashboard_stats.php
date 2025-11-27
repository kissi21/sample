<?php
header('Content-Type: application/json');
include '../config.php';

try {
    $stmt = $conn->query("SELECT strand, COUNT(*) as count FROM applications WHERE status='Approved' GROUP BY strand");
    $strandData = $stmt->fetchAll();
    
    $stmt = $conn->query("SELECT barangay, COUNT(*) as count FROM applications WHERE status='Approved' GROUP BY barangay");
    $barangayData = $stmt->fetchAll();
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM applications WHERE status='Approved'");
    $totalStudents = $stmt->fetch()['total'];
    
    $stmt = $conn->query("SELECT voucher_type, COUNT(*) as count FROM applications GROUP BY voucher_type");
    $voucherStats = $stmt->fetchAll();
    
    echo json_encode([
        'status'=>'success',
        'strandData'=>$strandData,
        'barangayData'=>$barangayData,
        'totalStudents'=>$totalStudents,
        'voucherStats'=>$voucherStats
    ]);
} catch(Exception $e) {
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]);
}
?>
