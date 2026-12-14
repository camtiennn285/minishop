<?php
require __DIR__ . '/lib/bootstrap.php';
$products = $pdo->query('SELECT id, name, price, qty FROM products ORDER BY id DESC')->fetchAll();
$pageTitle = 'Sản phẩm';
require __DIR__ . '/partials/header.php';
?>
<section class="panel table-wrap">
  <table class="table">
    <tr><th>#</th><th>Tên</th><th>Giá</th><th>Số lượng</th></tr>
    <?php foreach ($products as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= e($p['name']) ?></td>
        <td><?= format_vnd($p['price']) ?></td>
        <td><?= (int)$p['qty'] ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
