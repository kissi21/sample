<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['error' => 'Invalid application ID']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    
    if (!$row) {
        echo json_encode(['error' => 'Application not found']);
        exit;
    }
    
    $fullname = trim($row['lastName'] . ', ' . $row['firstName'] . ' ' . ($row['middleName'] ?? '') . ' ' . ($row['suffix'] ?? ''));
    
    $docs = [];
    if (!empty($row['documents'])) {
        $docPaths = explode(',', $row['documents']);
        foreach ($docPaths as $doc) {
            $doc = trim($doc);
            if (!empty($doc)) {
                $docs[] = $doc;
            }
        }
    }
    
    $application = [
        'id' => $row['id'],
        'fullname' => $fullname,
        'name' => $fullname,
        'lastName' => $row['lastName'],
        'firstName' => $row['firstName'],
        'middleName' => $row['middleName'],
        'suffix' => $row['suffix'],
        'schoolYear' => $row['schoolYear'],
        'lrn' => $row['lrn'],
        'returning' => $row['isReturning'],
        'gradeLevel' => $row['gradeLevel'],
        'lastGrade' => $row['lastGrade'],
        'lastSY' => $row['lastSY'],
        'lastSchool' => $row['lastSchool'],
        'schoolType' => $row['schoolType'],
        'strand' => $row['strand'],
        'program' => $row['strand'],
        'schoolName' => $row['schoolName'],
        'schoolID' => $row['schoolID'],
        'schoolAddress' => $row['schoolAddress'],
        'psaNo' => $row['psaNo'],
        'studentLRN' => $row['studentLRN'],
        'birthDate' => $row['birthDate'],
        'age' => $row['age'],
        'sex' => $row['sex'],
        'motherTongue' => $row['motherTongue'],
        'religion' => $row['religion'],
        'province' => $row['province'],
        'city' => $row['city'],
        'barangay' => $row['barangay'],
        'address' => $row['address'],
        'region' => $row['region'],
        'fatherName' => $row['fatherName'],
        'motherName' => $row['motherName'],
        'guardianName' => $row['guardianName'],
        'fatherContact' => $row['fatherContact'],
        'motherContact' => $row['motherContact'],
        'guardianContact' => $row['guardianContact'],
        'documents' => $docs,
        'status' => $row['status'] ?? 'Pending',
        'created_at' => $row['created_at']
    ];
    
    echo json_encode($application);
    
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
