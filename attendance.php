<?php
require 'config.php'; require 'includes/functions.php'; login_required();
$uid=$_SESSION['user']['id']; $today=date('Y-m-d');
$q=$pdo->prepare("SELECT * FROM attendance WHERE user_id=? AND work_date=? ORDER BY id DESC LIMIT 1"); $q->execute([$uid,$today]); $row=$q->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['act']??'')==='in' && (!$row || $row['check_out'])) {
   $pdo->prepare("INSERT INTO attendance(user_id,work_date,check_in) VALUES(?,?,NOW())")->execute([$uid,$today]); notice('Giriş saatin kaydedildi.');
 } elseif(($_POST['act']??'')==='out' && $row && !$row['check_out']) {
   $pdo->prepare("UPDATE attendance SET check_out=NOW() WHERE id=?")->execute([$row['id']]); notice('Çıkış saatin kaydedildi.');
 }
 go('attendance.php');
}
$q=$pdo->prepare("SELECT * FROM attendance WHERE user_id=? AND work_date=? ORDER BY id DESC LIMIT 1");$q->execute([$uid,$today]);$row=$q->fetch();
$title='Giriş / Çıkış'; require 'includes/header.php'; ?>
<h1>Personel Giriş / Çıkış</h1><section class="card narrow">
<?php if(!$row):?><p>Bugün henüz giriş yapmadınız.</p><form method="post"><button name="act" value="in">Giriş yap</button></form>
<?php elseif(!$row['check_out']):?><p class="success">Giriş yapıldı: <?=e(date('H:i',strtotime($row['check_in'])))?></p><form method="post"><button class="danger" name="act" value="out">Çıkış yap</button></form>
<?php else:?><p>Bugünkü mesainiz tamamlandı.</p><p>Giriş: <?=e(date('H:i',strtotime($row['check_in'])))?> · Çıkış: <?=e(date('H:i',strtotime($row['check_out'])))?></p><?php endif;?>
</section><?php require 'includes/footer.php'; ?>
