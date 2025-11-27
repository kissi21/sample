<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

if (!isset($conn)) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$program = isset($_GET['program']) ? $_GET['program'] : 'all';

try {
    $query = "SELECT * FROM students WHERE 1=1";
    $params = [];
    
    if ($status !== 'all') {
        $query .= " AND enrollment_status = ?";
        $params[] = $status;
    }
    
    if ($program !== 'all') {
        $query .= " AND strand = ?";
        $params[] = $program;
    }
    
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->execute($params);
        $students = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $students]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Query preparation failed']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
