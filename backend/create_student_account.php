<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'registrar') {
    echo json_encode(['status'=>'error', 'msg'=>'Unauthorized']);
    exit;
}

include '../config.php';

$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$email = $_POST['email'] ?? '';
$strand = $_POST['strand'] ?? '';
$yearLevel = $_POST['yearLevel'] ?? '';
$voucherType = $_POST['voucherType'] ?? 'non-voucher';
$applicationId = $_POST['applicationId'] ?? 0;

if (!$firstName || !$lastName || !$email || !$strand) {
    echo json_encode(['status'=>'error', 'msg'=>'Missing required fields']);
    exit;
}

try {
    $tempPassword = bin2hex(random_bytes(4));
    $username = strtolower($firstName[0] . $lastName . rand(100,999));
    $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
    
    $conn->beginTransaction();
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $hashedPassword, "$firstName $lastName", 'student']);
    $userId = $conn->lastInsertId();
    
    $stmt = $conn->prepare("INSERT INTO students (user_id, application_id, firstName, lastName, email, strand, year_level, voucher_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $applicationId, $firstName, $lastName, $email, $strand, $yearLevel, $voucherType]);
    
    if ($applicationId) {
        $stmt = $conn->prepare("UPDATE applications SET status='Approved' WHERE id=?");
        $stmt->execute([$applicationId]);
    }
    
    $conn->commit();
    
    echo json_encode(['status'=>'success', 'username'=>$username, 'password'=>$tempPassword, 'userId'=>$userId]);
} catch(Exception $e) {
    $conn->rollBack();
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]);
}
?>
