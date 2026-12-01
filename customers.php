<?php
require __DIR__ . '/config/database.php';
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');
 if($name===''||!preg_match('/^[0-9+\-\s]{9,15}$/',$phone))$error='Tên không được để trống và số điện thoại phải hợp lệ.';
 else{try{$s=$pdo->prepare("INSERT INTO customers(name,phone) VALUES(?,?)");$s->execute([$name,$phone]);header('Location: customers.php');exit;}catch(PDOException $e){$error='Số điện thoại đã tồn tại.';}}
}
$rows=$pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Khách hàng - Booba</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">🧋 BOOBA</div><p class="muted">QUẢN LÝ CỬA HÀNG</p><a href="index.php">Tổng quan</a><a href="products.php">Sản phẩm</a><a class="active" href="customers.php">Khách hàng</a><a href="orders.php">Đơn hàng</a></aside><main class="main"><header><div><p class="eyebrow">KHÁCH HÀNG</p><h1>Quản lý khách hàng</h1></div></header><section class="panel"><h2>Thêm khách hàng</h2><?php if($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?><form method="post" class="form-grid"><label>Họ và tên<input name="name" required></label><label>Số điện thoại<input name="phone" required></label><div><button class="btn">Lưu khách hàng</button></div></form></section><section class="panel"><h2>Danh sách khách hàng</h2><div class="table-wrap"><table><thead><tr><th>Mã</th><th>Họ tên</th><th>Số điện thoại</th><th>Ngày tạo</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= h($r['name']) ?></td><td><?= h($r['phone']) ?></td><td><?= h($r['created_at']) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="4">Chưa có khách hàng.</td></tr><?php endif; ?></tbody></table></div></section></main></div></body></html>
