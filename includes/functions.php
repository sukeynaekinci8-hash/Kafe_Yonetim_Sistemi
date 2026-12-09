<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function login_required() {
  if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }
}
function role_required($roles) {
  login_required();
  if (!in_array($_SESSION['user']['role'], (array)$roles, true)) { http_response_code(403); exit('Bu sayfaya erişim yetkiniz yok.'); }
}
function go($url) { header("Location: $url"); exit; }
function notice($msg) { $_SESSION['notice'] = $msg; }
function show_notice() {
  if (!empty($_SESSION['notice'])) { echo '<div class="notice">'.e($_SESSION['notice']).'</div>'; unset($_SESSION['notice']); }
}
