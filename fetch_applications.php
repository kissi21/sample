<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

echo "<h2>🧩 DEBUG MODE — fetch_applications.php</h2>";

// ✅ Check DB connection
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
} else {
    echo "✅ Connected to database successfully.<br>";
}

// ✅ Check which database you're using
$dbres = $conn->query("SELECT DATABASE() AS db");
$db = $dbres ? $dbres->fetch_assoc()['db'] : 'unknown';
echo "📁 Using database: <strong>$db</strong><br>";

// ✅ Check if applications table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'applications'");
if ($tableCheck->num_rows == 0) {
    die("❌ Table <strong>applications</strong> not found in database <strong>$db</strong>!");
} else {
    echo "✅ Table <strong>applications</strong> exists.<br>";
}

// ✅ Check columns in the table
$columns = $conn->query("SHOW COLUMNS FROM applications");
if ($columns) {
    echo "📋 Columns: ";
    while ($col = $columns->fetch_assoc()) {
        echo $col['Field'] . " ";
    }
    echo "<br><br>";
}

// ✅ Run the query
$sql = "SELECT id, lastName, firstName, strand, status, created_at FROM applications ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("❌ SQL error: " . $conn->error);
}

// ✅ Count rows
if ($result->num_rows == 0) {
    die("⚠️ No records found in <strong>applications</strong> table.");
}

echo "✅ Found " . $result->num_rows . " record(s):<br><br>";

// ✅ Display rows
while ($row = $result->fetch_assoc()) {
    echo "🧾 <b>" . htmlspecialchars($row['lastName']) . ", " . htmlspecialchars($row['firstName']) . "</b> " .
         "| Strand: " . htmlspecialchars($row['strand']) .
         " | Status: " . htmlspecialchars($row['status']) .
         " | Date: " . htmlspecialchars($row['created_at']) . "<br>";
}

$conn->close();
?>
