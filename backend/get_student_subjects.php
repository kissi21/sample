<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['status'=>'error', 'msg'=>'Unauthorized']);
    exit;
}

include '../config.php';

try {
    $stmt = $conn->prepare("SELECT strand, year_level FROM students WHERE user_id=? LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch();
    
    if (!$student) {
        echo json_encode(['status'=>'error', 'msg'=>'Student not found']);
        exit;
    }
    
    $curriculum = include '../curriculum.php';
    $strand = $student['strand'];
    $yearLevel = strtolower(str_replace(' ', '', $student['year_level']));
    
    if (!isset($curriculum[$strand])) {
        echo json_encode(['status'=>'error', 'msg'=>'Curriculum not found for strand']);
        exit;
    }
    
    $subjects = $curriculum[$strand][$yearLevel] ?? [];
    
    echo json_encode(['status'=>'success', 'student'=>$student, 'subjects'=>$subjects]);
} catch(Exception $e) {
    echo json_encode(['status'=>'error', 'msg'=>$e->getMessage()]);
}
?>
