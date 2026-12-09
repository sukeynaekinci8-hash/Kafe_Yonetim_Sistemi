<?php
require '../config.php'; require '../includes/functions.php'; role_required('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$username=trim($_POST['username']??'');$password=$_POST['password']??'';$role=$_POST['role']??'garson';
 if($name && $username && strlen($password)>=6 && in_array($role,['garson','kasiyer'])) {
  try{$s=$pdo->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,?)");$s->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT),$role]);notice('Personel hesabı oluşturuldu.');}
  catch(PDOException $e){notice('Kullanıcı adı zaten kayıtlı.');}
 }else notice('Bilgileri kontrol edin. Şifre en az 6 karakter olmalı.');
 header('Location: staff.php');exit;
}
$people=$pdo->query("SELECT id,name,username,role,is_active FROM users WHERE role IN('garson','kasiyer') ORDER BY name")->fetchAll();
$title='Personeller';require '../includes/header.php';?>
<h1>Personel Yönetimi</h1><div class="split"><section class="card"><h2>Yeni personel</h2><form method="post"><label>Ad soyad</label><input name="name" required><label>Kullanıcı adı</label><input name="username" required><label>Şifre (min. 6 karakter)</label><input type="password" name="password" minlength="6" required><label>Görev</label><select name="role"><option value="garson">Garson</option><option value="kasiyer">Kasiyer</option></select><button>Hesap oluştur</button></form></section>
<section class="card"><h2>Kayıtlı personeller</h2><div class="tablewrap"><table><tr><th>Ad</th><th>Kullanıcı</th><th>Görev</th><th>Durum</th></tr><?php foreach($people as $p):?><tr><td><?=e($p['name'])?></td><td><?=e($p['username'])?></td><td><?=e($p['role'])?></td><td><?= $p['is_active']?'Aktif':'Pasif'?></td></tr><?php endforeach;?></table></div></section></div>
<?php require '../includes/footer.php';?>
