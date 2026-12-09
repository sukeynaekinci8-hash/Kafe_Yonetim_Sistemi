<?php
require '../config.php';require '../includes/functions.php';role_required('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$price=(float)($_POST['price']??0);
 if($name!=='' && $price>0){$pdo->prepare("INSERT INTO products(name,price) VALUES(?,?)")->execute([$name,$price]);notice('Ürün eklendi.');}else notice('Ürün adı ve geçerli fiyat girin.');
 header('Location: products.php');exit;
}
$items=$pdo->query("SELECT * FROM products ORDER BY name")->fetchAll();$title='Ürünler';require '../includes/header.php';?>
<h1>Menü / Ürün Yönetimi</h1><div class="split"><section class="card"><h2>Ürün ekle</h2><form method="post"><label>Ürün adı</label><input name="name" required><label>Fiyat (TL)</label><input name="price" type="number" min="0.01" step="0.01" required><button>Ürünü ekle</button></form></section><section class="card"><h2>Menü</h2><table><tr><th>Ürün</th><th>Fiyat</th></tr><?php foreach($items as $i):?><tr><td><?=e($i['name'])?></td><td><?=number_format($i['price'],2,',','.')?> TL</td></tr><?php endforeach;?></table></section></div>
<?php require '../includes/footer.php';?>
