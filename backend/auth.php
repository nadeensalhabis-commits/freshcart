<?php
require 'db.php';
$name = trim($in['username'] ?? ''); $pass = $in['password'] ?? '';
if (strlen($name) < 3 || strlen($pass) < 6) out(['error' => 'Username 3+ and password 6+ characters'], 400);
$u = q('SELECT * FROM users WHERE username = ?', [$name])->fetch();
if (($in['action'] ?? '') === 'register') {
  if ($u) out(['error' => 'Username already taken'], 409);
  q('INSERT INTO users(username, password) VALUES(?, ?)', [$name, password_hash($pass, PASSWORD_DEFAULT)]);
  $u = ['id' => $db->lastInsertId(), 'role' => 'customer'];
} elseif (!$u || !password_verify($pass, $u['password'])) out(['error' => 'Wrong username or password'], 401);
$token = bin2hex(random_bytes(32));
q('UPDATE users SET token = ? WHERE id = ?', [$token, $u['id']]);
out(['id' => (int)$u['id'], 'role' => $u['role'], 'token' => $token]);
