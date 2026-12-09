<?php
require 'config.php'; require 'includes/functions.php'; login_required();
$title='Genel Bakış'; require 'includes/header.php';
$role=$_SESSION['user']['role'];
?>
<h1>Merhaba, <?=e($_SESSION['user']['name'])?></h1><p class="muted">Kafe yönetim sistemine hoş geldiniz.</p>
<div class="cards">
<?php if($role==='admin'): ?>
<a class="card" href="admin/staff.php"><h2>👥 Personel</h2><p>Garson ve kasiyer hesaplarını yönetin.</p></a>
<a class="card" href="admin/products.php"><h2>☕ Ürünler</h2><p>Menüye ürün ekleyin ve fiyatları düzenleyin.</p></a>
<a class="card" href="admin/report.php"><h2>📊 Raporlar</h2><p>Satış ve personel kayıtlarını inceleyin.</p></a>
<?php elseif($role==='garson'): ?>
<a class="card" href="garson/tables.php"><h2>🪑 Masalar ve Siparişler</h2><p>Masa seçin, sipariş oluşturun.</p></a>
<?php else: ?>
<a class="card" href="kasiyer/payments.php"><h2>💳 Ödemeler</h2><p>Ödenmemiş siparişleri görüntüleyin ve tahsilat yapın.</p></a>
<?php endif;?>
<a class="card" href="attendance.php"><h2>🕒 Giriş / Çıkış</h2><p>Mesai başlangıcınızı ve bitişinizi kaydedin.</p></a>
</div>
<?php require 'includes/footer.php'; ?>
