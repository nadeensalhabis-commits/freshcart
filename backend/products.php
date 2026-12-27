<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') { user(); out(q('SELECT * FROM products WHERE deleted = 0')->fetchAll()); }
owner();
$action = $in['action'] ?? '';
if ($action === 'delete') { q('UPDATE products SET deleted = 1 WHERE id = ?', [$in['id']]); out(['ok' => true]); }
if (trim($in['name'] ?? '') === '' || trim($in['category'] ?? '') === '' || ($in['price'] ?? -1) < 0 || ($in['stock'] ?? -1) < 0)
  out(['error' => 'Invalid product'], 400);
$v = [$in['name'], $in['description'] ?? '', $in['price'], $in['category'], $in['stock'], $in['image'] ?? null, (int)($in['available'] ?? 1)];
if ($action === 'edit') {
  $v[] = $in['id'];
  q('UPDATE products SET name=?, description=?, price=?, category=?, stock=?, image=?, available=? WHERE id=?', $v);
  out(['ok' => true]);
}
q('INSERT INTO products(name, description, price, category, stock, image, available) VALUES(?,?,?,?,?,?,?)', $v);
out(['id' => (int)$db->lastInsertId()]);
