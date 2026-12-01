<?php
require __DIR__ . '/config/database.php';
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$orders = $pdo->query("SELECT COUNT(*) AS c, COALESCE(SUM(total),0) AS revenue FROM orders WHERE status='Hoàn thành'")->fetch();
$customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$recent = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5")->fetchAll();
function money($n) { return number_format((float)$n, 0, ',', '.') . 'đ'; }
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Booba - Quản lý quán trà sữa</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="layout"><aside class="sidebar"><div class="brand">🧋 BOOBA</div><p class="muted">QUẢN LÝ CỬA HÀNG</p>
<a class="active" href="index.php">Tổng quan</a><a href="products.php">Sản phẩm</a><a href="customers.php">Khách hàng</a><a href="orders.php">Đơn hàng</a>
<div class="side-note">Hệ thống quản lý<br>quán trà sữa Booba</div></aside>
<main class="main"><header><div><p class="eyebrow">BOOBA MANAGEMENT</p><h1>Tổng quan</h1><p class="muted">Chào mừng bạn đến với hệ thống quản lý Booba.</p></div><span class="user">Quản trị viên</span></header>
<section class="stats"><div class="stat"><span>Doanh thu hoàn thành</span><strong><?= money($orders['revenue']) ?></strong></div><div class="stat"><span>Đơn hàng hoàn thành</span><strong><?= (int)$orders['c'] ?></strong></div><div class="stat"><span>Khách hàng</span><strong><?= (int)$customers ?></strong></div><div class="stat"><span>Sản phẩm</span><strong><?= count($products) ?></strong></div></section>
<section class="panel"><div class="panel-head"><div><h2>Sản phẩm nổi bật</h2><p class="muted">Danh sách món đang kinh doanh</p></div><a class="btn" href="products.php">Quản lý sản phẩm</a></div>
<div class="table-wrap"><table><thead><tr><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá bán</th><th>Tồn kho</th></tr></thead><tbody>
<?php foreach(array_slice($products,0,6) as $p): ?><tr><td><b><?= htmlspecialchars($p['name']) ?></b></td><td><?= htmlspecialchars($p['category']) ?></td><td><?= money($p['price']) ?></td><td><?= (int)$p['stock'] ?></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="4">Chưa có sản phẩm.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="panel"><h2>Đơn hàng gần đây</h2><div class="table-wrap"><table><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead><tbody>
<?php foreach($recent as $o): ?><tr><td>#<?= $o['id'] ?></td><td><?= htmlspecialchars($o['customer_name']) ?></td><td><?= money($o['total']) ?></td><td><span class="pill"><?= htmlspecialchars($o['status']) ?></span></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="4">Chưa có đơn hàng.</td></tr><?php endif; ?></tbody></table></div></section></main></div></body></html>
