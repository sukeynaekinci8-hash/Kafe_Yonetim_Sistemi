<?php
require '../config.php';require '../includes/functions.php';role_required('garson');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $table=(int)($_POST['table_no']??0);$product=(int)($_POST['product_id']??0);$qty=max(1,(int)($_POST['quantity']??1));
 $q=$pdo->prepare("SELECT id,price FROM products WHERE id=? AND is_active=1");$q->execute([$product]);$p=$q->fetch();
 if($table>0 && $p){$pdo->prepare("INSERT INTO orders(table_no,created_by,status,total) VALUES(?,?,'pending',?)")->execute([$table,$_SESSION['user']['id'],$p['price']*$qty]);$oid=(int)$pdo->lastInsertId();$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)")->execute([$oid,$product,$qty,$p['price']]);notice('Sipariş oluşturuldu.');}
 else notice('Masa ve ürün seçimini kontrol edin.');
 header('Location: tables.php');exit;
}
$products=$pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY name")->fetchAll();
$orders=$pdo->query("SELECT o.*,u.name AS waiter FROM orders o JOIN users u ON u.id=o.created_by ORDER BY o.id DESC LIMIT 30")->fetchAll();
$title='Masalar ve Sipariş';require '../includes/header.php';?>
<h1>Garson · Masa ve Sipariş</h1><div class="split"><section class="card"><h2>Yeni sipariş</h2><form method="post"><label>Masa numarası</label><input type="number" min="1" name="table_no" required><label>Ürün</label><select name="product_id" required><?php foreach($products as $p):?><option value="<?=$p['id']?>"><?=e($p['name'])?> — <?=number_format($p['price'],2,',','.')?> TL</option><?php endforeach;?></select><label>Adet</label><input type="number" min="1" name="quantity" value="1"><button>Siparişi oluştur</button></form></section><section class="card"><h2>Son siparişler</h2><table><tr><th>Masa</th><th>Tutar</th><th>Durum</th></tr><?php foreach($orders as $o):?><tr><td><?= (int)$o['table_no']?></td><td><?=number_format($o['total'],2,',','.')?> TL</td><td><?=e($o['status'])?></td></tr><?php endforeach;?></table></section></div>
<?php require '../includes/footer.php';?>
