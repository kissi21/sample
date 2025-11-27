<?php
$dbFile = __DIR__ . '/database.db';

try {
    $conn = new PDO('sqlite:' . $dbFile);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    $conn->exec("CREATE TABLE IF NOT EXISTS applications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        schoolYear TEXT,
        lrn TEXT,
        isReturning TEXT,
        gradeLevel TEXT,
        lastGrade TEXT,
        lastSY TEXT,
        lastSchool TEXT,
        schoolType TEXT,
        strand TEXT,
        schoolName TEXT,
        schoolID TEXT,
        schoolAddress TEXT,
        psaNo TEXT,
        studentLRN TEXT,
        lastName TEXT,
        firstName TEXT,
        middleName TEXT,
        suffix TEXT,
        birthDate TEXT,
        age INTEGER,
        sex TEXT,
        motherTongue TEXT,
        religion TEXT,
        province TEXT,
        city TEXT,
        barangay TEXT,
        address TEXT,
        region TEXT,
        fatherName TEXT,
        motherName TEXT,
        guardianName TEXT,
        fatherContact TEXT,
        motherContact TEXT,
        guardianContact TEXT,
        documents TEXT,
        status TEXT DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS admin (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        fullname TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    $row = $result->fetch();
    if ($row['count'] == 0) {
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin (username, password, fullname) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $defaultPassword, 'Administrator']);
    }
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
