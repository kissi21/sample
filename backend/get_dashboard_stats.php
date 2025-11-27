<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

if (!isset($conn)) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

try {
    // Students per strand
    $strandQuery = "SELECT strand, COUNT(*) as count FROM students WHERE enrollment_status != 'archived' GROUP BY strand ORDER BY strand";
    $strandStmt = $conn->prepare($strandQuery);
    $strandStmt->execute();
    $strandData = $strandStmt->fetchAll();
    
    // Students per barangay - from applications table (has barangay data)
    $barangayQuery = "SELECT COALESCE(barangay, 'Unknown') as barangay, COUNT(*) as count FROM applications WHERE status = 'approved' GROUP BY barangay ORDER BY count DESC LIMIT 6";
    $barangayStmt = $conn->prepare($barangayQuery);
    $barangayStmt->execute();
    $barangayData = $barangayStmt->fetchAll();
    
    // Gender distribution - from applications
    $genderQuery = "SELECT sex as gender, COUNT(*) as count FROM applications WHERE status = 'approved' GROUP BY sex";
    $genderStmt = $conn->prepare($genderQuery);
    $genderStmt->execute();
    $genderData = $genderStmt->fetchAll();
    
    // Overall stats
    $totalStudentsQuery = "SELECT COUNT(*) as count FROM students";
    $totalStudentsStmt = $conn->prepare($totalStudentsQuery);
    $totalStudentsStmt->execute();
    $totalStudents = $totalStudentsStmt->fetch()['count'];
    
    $newEnrolleesQuery = "SELECT COUNT(*) as count FROM students WHERE enrollment_status = 'pending'";
    $newEnrolleesStmt = $conn->prepare($newEnrolleesQuery);
    $newEnrolleesStmt->execute();
    $newEnrollees = $newEnrolleesStmt->fetch()['count'];
    
    $activeUsersQuery = "SELECT COUNT(*) as count FROM users WHERE status = 'active'";
    $activeUsersStmt = $conn->prepare($activeUsersQuery);
    $activeUsersStmt->execute();
    $activeUsers = $activeUsersStmt->fetch()['count'];
    
    echo json_encode([
        'success' => true,
        'strands' => $strandData,
        'barangays' => $barangayData,
        'genders' => $genderData,
        'totalStudents' => $totalStudents,
        'newEnrollees' => $newEnrollees,
        'activeUsers' => $activeUsers
    ]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
