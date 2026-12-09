<?php
require '../config.php';require '../includes/functions.php';role_required('admin');
$paid=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='paid' AND DATE(paid_at)=CURDATE()")->fetchColumn();
$staff=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role IN('garson','kasiyer') AND is_active=1")->fetchColumn();
$working=(int)$pdo->query("SELECT COUNT(*) FROM attendance WHERE work_date=CURDATE() AND check_in IS NOT NULL AND check_out IS NULL")->fetchColumn();
$title='Raporlar';require '../includes/header.php';?>
<h1>Yönetici Raporları</h1><div class="cards"><section class="card"><small>Bugünkü tahsilat</small><h2><?=number_format($paid,2,',','.')?> TL</h2></section><section class="card"><small>Aktif personel</small><h2><?=$staff?></h2></section><section class="card"><small>Şu an mesaisi açık</small><h2><?=$working?></h2></section></div>
<section class="card"><h2>Personel mesai kayıtları</h2><?php $rows=$pdo->query("SELECT a.work_date,a.check_in,a.check_out,u.name,u.role FROM attendance a JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 50")->fetchAll();?><div class="tablewrap"><table><tr><th>Tarih</th><th>Personel</th><th>Görev</th><th>Giriş</th><th>Çıkış</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['work_date'])?></td><td><?=e($r['name'])?></td><td><?=e($r['role'])?></td><td><?=e(date('H:i',strtotime($r['check_in'])))?></td><td><?=$r['check_out']?e(date('H:i',strtotime($r['check_out']))):'Devam ediyor'?></td></tr><?php endforeach;?></table></div></section>
<?php require '../includes/footer.php';?>
