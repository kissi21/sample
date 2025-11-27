<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';

header('Content-Type: application/json');
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $schoolYear = $_POST['schoolYear'] ?? '';
    $lrn = $_POST['lrn'] ?? '';
    $returning = $_POST['returning'] ?? '';
    $gradeLevel = $_POST['gradeLevel'] ?? '';
    $lastGrade = $_POST['lastGrade'] ?? '';
    $lastSY = $_POST['lastSY'] ?? '';
    $lastSchool = $_POST['lastSchool'] ?? '';
    $schoolType = $_POST['schoolType'] ?? '';
    $strand = $_POST['strand'] ?? '';
    $schoolName = $_POST['schoolName'] ?? '';
    $schoolID = $_POST['schoolID'] ?? '';
    $schoolAddress = $_POST['schoolAddress'] ?? '';
    $psaNo = $_POST['psaNo'] ?? '';
    $studentLRN = $_POST['studentLRN'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $firstName = $_POST['firstName'] ?? '';
    $middleName = $_POST['middleName'] ?? '';
    $suffix = $_POST['suffix'] ?? '';
    $birthDate = $_POST['birthDate'] ?? '';
    $age = $_POST['age'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $motherTongue = $_POST['motherTongue'] ?? '';
    $religion = $_POST['religion'] ?? '';
    $province = $_POST['province'] ?? '';
    $city = $_POST['city'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $address = $_POST['address'] ?? '';
    $region = $_POST['region'] ?? '';
    $fatherName = $_POST['fatherName'] ?? '';
    $motherName = $_POST['motherName'] ?? '';
    $guardianName = $_POST['guardianName'] ?? '';
    $fatherContact = $_POST['fatherContact'] ?? '';
    $motherContact = $_POST['motherContact'] ?? '';
    $guardianContact = $_POST['guardianContact'] ?? '';

    // Handle uploaded files
    $documents = [];
    if (!empty($_FILES)) {
        foreach ($_FILES as $file) {
            if ($file['error'] == 0) {
                $targetDir = 'uploads/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $targetFile = $targetDir . time() . '_' . basename($file['name']);
                if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                    $documents[] = $targetFile;
                }
            }
        }
    }

    $docsString = implode(',', $documents);

    $stmt = $conn->prepare("INSERT INTO applications 
        (schoolYear, lrn, returning, gradeLevel, lastGrade, lastSY, lastSchool, schoolType, strand, schoolName, schoolID, schoolAddress, psaNo, studentLRN, lastName, firstName, middleName, suffix, birthDate, age, sex, motherTongue, religion, province, city, barangay, address, region, fatherName, motherName, guardianName, fatherContact, motherContact, guardianContact, documents)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("ssssssssssssssssssisissssssssssss", 
        $schoolYear, $lrn, $returning, $gradeLevel, $lastGrade, $lastSY, $lastSchool, $schoolType, $strand, $schoolName, $schoolID, $schoolAddress, $psaNo, $studentLRN, $lastName, $firstName, $middleName, $suffix, $birthDate, $age, $sex, $motherTongue, $religion, $province, $city, $barangay, $address, $region, $fatherName, $motherName, $guardianName, $fatherContact, $motherContact, $guardianContact, $docsString);

    if ($stmt->execute()) {
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error','message'=>$stmt->error]);
    }

} else {
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
}
echo "Reached save_application.php"; 
exit;

?>
