<?php
require 'db.php';
$u = user();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $all = $u['role'] === 'owner';
  $orders = q('SELECT o.*, u.username AS customer FROM orders o JOIN users u ON u.id = o.user_id'
    . ($all ? '' : ' WHERE o.user_id = ?') . ' ORDER BY o.id DESC', $all ? [] : [$u['id']])->fetchAll();
  foreach ($orders as &$o) $o['items'] = q('SELECT i.product_id, p.name, i.quantity, i.price FROM order_items i
    JOIN products p ON p.id = i.product_id WHERE i.order_id = ?', [$o['id']])->fetchAll();
  out($orders);
}
if (($in['action'] ?? '') === 'status') {
  owner();
  $from = ['Accepted' => 'Pending', 'Rejected' => 'Pending', 'Delivered' => 'Accepted'][$in['status']] ?? out(['error' => 'Bad status'], 400);
  $db->beginTransaction();
  if (!q('UPDATE orders SET status=? WHERE id=? AND status=?', [$in['status'], $in['id'], $from])->rowCount())
    out(['error' => 'Change not allowed'], 409);
  if ($in['status'] === 'Rejected') q('UPDATE products p JOIN order_items i ON i.product_id = p.id
    SET p.stock = p.stock + i.quantity WHERE i.order_id = ?', [$in['id']]);
  $db->commit(); out(['ok' => true]);
}
// place order; client_uuid stops an offline retry creating a duplicate
$uuid = $in['client_uuid'] ?? ''; $items = $in['items'] ?? [];
if (!$uuid || !$items) out(['error' => 'Empty order'], 400);
$old = q('SELECT id FROM orders WHERE client_uuid = ? AND user_id = ?', [$uuid, $u['id']])->fetch();
if ($old) out(['id' => (int)$old['id']]);
$db->beginTransaction();
q('INSERT INTO orders(user_id, client_uuid) VALUES(?, ?)', [$u['id'], $uuid]);
$id = $db->lastInsertId(); $total = 0;
foreach ($items as $i) {
  $p = q('SELECT * FROM products WHERE id=? AND deleted=0 AND available=1 FOR UPDATE', [$i['product_id']])->fetch();
  $n = (int)$i['quantity'];
  if (!$p || $n < 1 || $n > $p['stock']) out(['error' => 'Product unavailable or not enough stock'], 409);
  q('INSERT INTO order_items(order_id, product_id, quantity, price) VALUES(?,?,?,?)', [$id, $p['id'], $n, $p['price']]);
  q('UPDATE products SET stock = stock - ? WHERE id = ?', [$n, $p['id']]);
  $total += $n * $p['price'];
}
q('UPDATE orders SET total=? WHERE id=?', [$total, $id]);
$db->commit(); out(['id' => (int)$id]);
