<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

echo "<h2>🧩 DEBUG MODE — fetch_applications.php</h2>";

try {
    echo "✅ Connected to database successfully.<br>";

    $tableCheck = $conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='applications'");
    $tables = $tableCheck->fetchAll();
    
    if (count($tables) == 0) {
        die("❌ Table <strong>applications</strong> not found!");
    } else {
        echo "✅ Table <strong>applications</strong> exists.<br>";
    }

    $columns = $conn->query("PRAGMA table_info(applications)");
    if ($columns) {
        echo "📋 Columns: ";
        while ($col = $columns->fetch()) {
            echo $col['name'] . " ";
        }
        echo "<br><br>";
    }

    $sql = "SELECT id, lastName, firstName, strand, status, created_at FROM applications ORDER BY id DESC";
    $result = $conn->query($sql);

    $rows = $result->fetchAll();
    
    if (count($rows) == 0) {
        die("⚠️ No records found in <strong>applications</strong> table.");
    }

    echo "✅ Found " . count($rows) . " record(s):<br><br>";

    foreach ($rows as $row) {
        echo "🧾 <b>" . htmlspecialchars($row['lastName']) . ", " . htmlspecialchars($row['firstName']) . "</b> " .
             "| Strand: " . htmlspecialchars($row['strand']) .
             " | Status: " . htmlspecialchars($row['status']) .
             " | Date: " . htmlspecialchars($row['created_at']) . "<br>";
    }
} catch(PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
?>
