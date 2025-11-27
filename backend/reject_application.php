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
    // Delete the application
    $stmt = $conn->prepare("DELETE FROM applications WHERE id = ?");
    $result = $stmt->execute([$applicationId]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Application rejected and deleted']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to reject application']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
