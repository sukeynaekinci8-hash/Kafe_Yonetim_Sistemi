<?php
require 'config.php';
require 'includes/functions.php';

if (!empty($_SESSION['user'])) go('dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] ===
 'POST') {
    $q = $pdo->prepare("SELECT
     id,name,username,password,role FROM
      users WHERE username=? AND
    is_active=1");

    $q->execute([trim($_POST['username'] ??
     '')]);
    $u = $q->fetch();

    if ($u &&
     password_verify($_POST['password'] ??
      '', $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        go('dashboard.php');
    } else {
        $error = 'Kullanıcı adı veya
         şifre hatalı.';
    }
}

$title = 'Giriş';
require 'includes/header.php';
?>

<div class="login">
<section class="card">
<div class="cup">☕</div>
<small>KAFE YÖNETİM SİSTEMİ</small>
<h1>Hoş geldiniz</h1>
<p>Hesabınızla giriş yapın.</p>

<?php if($error): ?>
<div class="notice error"><?=e($error)?></div>
<?php endif; ?>

<form method="post">
<label>Kullanıcı adı</label>
<input name="username" required 
autofocus>
<label>Şifre</label>
<input type="password" name="password"
s required>
<button>Giriş yap</button>
</form>
</section>
</div>

<?php require 'includes/footer.php'; ?>
