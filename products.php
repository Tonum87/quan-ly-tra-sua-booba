<?php
require __DIR__ . '/config/database.php';
function h($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function money($n){return number_format((float)$n,0,',','.').'đ';}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $action=$_POST['action']??'';
  if($action==='save'){
    $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $cat=trim($_POST['category']??''); $price=(int)($_POST['price']??0); $stock=(int)($_POST['stock']??0);
    if($name===''||$cat===''||$price<=0||$stock<0){$error='Vui lòng nhập dữ liệu hợp lệ.';}
    else if($id){$s=$pdo->prepare("UPDATE products SET name=?,category=?,price=?,stock=? WHERE id=?");$s->execute([$name,$cat,$price,$stock,$id]);}
    else{$s=$pdo->prepare("INSERT INTO products(name,category,price,stock) VALUES(?,?,?,?)");$s->execute([$name,$cat,$price,$stock]);}
  } elseif($action==='delete'){ $s=$pdo->prepare("DELETE FROM products WHERE id=?");$s->execute([(int)$_POST['id']]); }
  if(!$error){header('Location: products.php');exit;}
}
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM products WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$products=$pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sản phẩm - Booba</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand">🧋 BOOBA</div><p class="muted">QUẢN LÝ CỬA HÀNG</p><a href="index.php">Tổng quan</a><a class="active" href="products.php">Sản phẩm</a><a href="customers.php">Khách hàng</a><a href="orders.php">Đơn hàng</a></aside><main class="main"><header><div><p class="eyebrow">DANH MỤC</p><h1>Quản lý sản phẩm</h1></div></header>
<section class="panel"><h2><?= $edit?'Cập nhật sản phẩm':'Thêm sản phẩm mới' ?></h2><?php if($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="form-grid"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= h($edit['id']??'') ?>">
<label>Tên sản phẩm<input name="name" required value="<?= h($edit['name']??'') ?>" placeholder="Ví dụ: Trà sữa truyền thống"></label>
<label>Danh mục<input name="category" required value="<?= h($edit['category']??'Trà sữa') ?>"></label>
<label>Giá bán (VNĐ)<input type="number" name="price" min="1" required value="<?= h($edit['price']??'') ?>"></label>
<label>Số lượng tồn<input type="number" name="stock" min="0" required value="<?= h($edit['stock']??'0') ?>"></label>
<div><button class="btn" type="submit"><?= $edit?'Lưu thay đổi':'Thêm sản phẩm' ?></button> <?php if($edit): ?><a class="btn secondary" href="products.php">Hủy</a><?php endif; ?></div></form></section>
<section class="panel"><h2>Danh sách sản phẩm</h2><div class="table-wrap"><table><thead><tr><th>Mã</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Thao tác</th></tr></thead><tbody><?php foreach($products as $p): ?><tr><td><?= $p['id'] ?></td><td><b><?= h($p['name']) ?></b></td><td><?= h($p['category']) ?></td><td><?= money($p['price']) ?></td><td><?= $p['stock'] ?></td><td><a href="?edit=<?= $p['id'] ?>">Sửa</a><form class="inline" method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="link danger" type="submit">Xóa</button></form></td></tr><?php endforeach; ?><?php if(!$products): ?><tr><td colspan="6">Chưa có sản phẩm.</td></tr><?php endif; ?></tbody></table></div></section></main></div></body></html>
