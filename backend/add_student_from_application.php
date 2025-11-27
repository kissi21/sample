<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

if (!isset($conn)) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

$applicationId = isset($_POST['application_id']) ? $_POST['application_id'] : null;

if (!$applicationId) {
    echo json_encode(['success' => false, 'error' => 'Application ID required']);
    exit;
}

try {
    // Get application details
    $appStmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
    $appStmt->execute([$applicationId]);
    $app = $appStmt->fetch();
    
    if (!$app) {
        echo json_encode(['success' => false, 'error' => 'Application not found']);
        exit;
    }
    
    // Insert student into students table
    $firstName = $app['firstName'];
    $lastName = $app['lastName'];
    $email = $app['firstName'] . '.' . $app['lastName'] . '@dbtc.student.com';
    $strand = $app['strand'];
    $year_level = '1';
    $enrollment_status = 'approved';
    
    $insertStmt = $conn->prepare("INSERT INTO students (firstName, lastName, email, strand, year_level, enrollment_status, application_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $insertStmt->execute([$firstName, $lastName, $email, $strand, $year_level, $enrollment_status, $applicationId]);
    
    if ($result) {
        // Update application status
        $updateStmt = $conn->prepare("UPDATE applications SET status = 'approved' WHERE id = ?");
        $updateStmt->execute([$applicationId]);
        
        echo json_encode(['success' => true, 'message' => 'Student added successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add student']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
