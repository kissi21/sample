<?php
// login.php
session_start();
include_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['status'=>'error', 'msg'=>'Invalid method']);
  exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
  echo json_encode(['status'=>'error','msg'=>'Missing credentials']);
  exit;
}

// Use prepared statement to avoid SQL injection
$stmt = $conn->prepare("SELECT id, username, password, fullname FROM admin WHERE username=? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
  echo json_encode(['status'=>'invalid','msg'=>'Invalid username or password']);
  exit;
}

$user = $res->fetch_assoc();
if (password_verify($password, $user['password'])) {
  // Auth success
  session_regenerate_id(true);
  $_SESSION['admin_id'] = $user['id'];
  $_SESSION['username'] = $user['username'];
  $_SESSION['fullname'] = $user['fullname'];
  echo json_encode(['status'=>'success']);
} else {
  echo json_encode(['status'=>'invalid','msg'=>'Invalid username or password']);
}
?>
