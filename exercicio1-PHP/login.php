<?php
session_start();

if (isset($_SESSION['user'])) {
  header('Location: produtos.php'); exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $users = require __DIR__ . '/usuarios.php';
  $u = trim($_POST['user'] ?? '');
  $p = $_POST['pass'] ?? '';
  if (isset($users[$u]) && password_verify($p, $users[$u])) {
    $_SESSION['user'] = $u;
    header('Location: produtos.php'); exit;
  } else {
    $err = 'Usuário ou senha inválidos.';
  }
}
?>
<!doctype html><meta charset="utf-8">
<title>Login - Loja</title>
<style>body{font-family:system-ui;margin:2rem}input{margin:.25rem 0}</style>
<h1>Login</h1>
<?php if($err): ?><p style="color:#c00"><?=htmlspecialchars($err)?></p><?php endif; ?>
<form method="post">
  <label>Usuário:<br><input name="user" required></label><br>
  <label>Senha:<br><input name="pass" type="password" required></label><br>
  <button>Entrar</button>
</form>

