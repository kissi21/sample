<?php
session_start();
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'error' => 'Invalid method']);
  exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
  echo json_encode(['success' => false, 'error' => 'Missing credentials']);
  exit;
}

try {
    $stmt = $conn->prepare("SELECT id, username, password, fullname, role FROM users WHERE username=? AND status='active' LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
      echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
      exit;
    }

    if (password_verify($password, $user['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['fullname'] = $user['fullname'];
      $_SESSION['role'] = $user['role'];
      echo json_encode([
        'success' => true,
        'id' => $user['id'],
        'username' => $user['username'],
        'fullname' => $user['fullname'],
        'role' => $user['role']
      ]);
    } else {
      echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>

