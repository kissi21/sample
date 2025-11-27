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
        voucher_type TEXT DEFAULT 'non-voucher',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        fullname TEXT,
        role TEXT NOT NULL,
        status TEXT DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        application_id INTEGER,
        firstName TEXT,
        lastName TEXT,
        email TEXT,
        strand TEXT,
        year_level TEXT,
        enrollment_status TEXT DEFAULT 'pending',
        payment_status TEXT DEFAULT 'pending',
        voucher_type TEXT DEFAULT 'non-voucher',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(application_id) REFERENCES applications(id)
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS enrollments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id INTEGER,
        subject_code TEXT,
        subject_name TEXT,
        semester TEXT,
        academic_year TEXT,
        grade TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(student_id) REFERENCES students(id)
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS payment_vouchers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        student_id INTEGER,
        voucher_code TEXT UNIQUE,
        amount REAL,
        status TEXT DEFAULT 'pending',
        validated_by INTEGER,
        validated_at DATETIME,
        FOREIGN KEY(student_id) REFERENCES students(id)
    )");
    
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='admin'");
    $row = $result->fetch();
    if ($row['count'] == 0) {
        $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', $defaultPassword, 'Administrator', 'admin']);
        
        $registrarPassword = password_hash('registrar123', PASSWORD_DEFAULT);
        $stmt->execute(['registrar', $registrarPassword, 'Registrar', 'registrar']);
        
        $cashierPassword = password_hash('cashier123', PASSWORD_DEFAULT);
        $stmt->execute(['cashier', $cashierPassword, 'Cashier', 'cashier']);
    }
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
