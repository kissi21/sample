<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include '../config.php';

try {
    $stmt = $conn->query("SELECT 
        id, 
        lastName, 
        firstName, 
        middleName,
        suffix,
        strand, 
        status, 
        created_at,
        province,
        city,
        barangay,
        address,
        birthDate,
        age,
        sex,
        fatherName,
        motherName,
        guardianName,
        fatherContact,
        motherContact,
        guardianContact,
        documents
    FROM applications ORDER BY id DESC");
    
    $applications = [];
    while ($row = $stmt->fetch()) {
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
        
        $applications[] = [
            'id' => $row['id'],
            'fullname' => $fullname,
            'name' => $fullname,
            'lastName' => $row['lastName'],
            'firstName' => $row['firstName'],
            'middleName' => $row['middleName'],
            'suffix' => $row['suffix'],
            'email' => '',
            'strand' => $row['strand'] ?? 'N/A',
            'program' => $row['strand'] ?? 'N/A',
            'status' => $row['status'] ?? 'Pending',
            'created_at' => $row['created_at'],
            'province' => $row['province'],
            'city' => $row['city'],
            'barangay' => $row['barangay'],
            'address' => $row['address'],
            'birthDate' => $row['birthDate'],
            'age' => $row['age'],
            'sex' => $row['sex'],
            'fatherName' => $row['fatherName'],
            'motherName' => $row['motherName'],
            'guardianName' => $row['guardianName'],
            'fatherContact' => $row['fatherContact'],
            'motherContact' => $row['motherContact'],
            'guardianContact' => $row['guardianContact'],
            'documents' => $docs
        ];
    }
    
    echo json_encode($applications);
    
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
