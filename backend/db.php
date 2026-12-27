<?php
header('Content-Type: application/json');
$db = new PDO('mysql:host=localhost;dbname=freshcart;charset=utf8mb4', 'root', '',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$in = json_decode(file_get_contents('php://input'), true) ?: [];
function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }
function q($sql, $args = []) { global $db; $s = $db->prepare($sql); $s->execute($args); return $s; }
function user() {
  $u = q('SELECT id, role FROM users WHERE token = ?', [$_SERVER['HTTP_X_TOKEN'] ?? ''])->fetch();
  return $u ?: out(['error' => 'Please log in'], 401);
}
function owner() { if (user()['role'] !== 'owner') out(['error' => 'Owner only'], 403); }
