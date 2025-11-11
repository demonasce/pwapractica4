<?php
require_once __DIR__.'/../lib/helpers.php';
$error=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  if($email&&$pass){ $st=db()->prepare('SELECT * FROM usuarios WHERE email=? LIMIT 1'); $st->execute([$email]); $u=$st->fetch();
    if($u && password_verify($pass,$u['contrasena'])){ $_SESSION['user']=['id'=>(int)$u['id'],'nombre'=>$u['nombre'],'email'=>$u['email'],'rol'=>(int)$u['rol']]; redirect('/index.php'); }
    else $error='Credenciales inválidas.';
  } else $error='Ingrese su email y contraseña.';
} ?>
<link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>">
<div class="container"><div class="card" style="max-width:480px;margin:10vh auto;">
<h1>Ingreso al sistema</h1><p style="color:#94a3b8">Docente (1) / Estudiante (2)</p>
<?php if($error): ?><div class="error"><?=h($error)?></div><?php endif; ?>
<form method="post"><div class="kv"><label>Email</label><input class="input" type="email" name="email" required></div>
<div class="kv"><label>Contraseña</label><input class="input" type="password" name="password" required></div>
<div style="margin-top:10px"><button class="btn primary" type="submit">Entrar</button></div></form>
<hr><p>Docente: <b>teacher@example.com</b> / <code>secret123</code></p><p>Estudiante: <b>student@example.com</b> / <code>secret123</code></p>
<p style="margin-top:8px"><a class="btn" href="<?= url('/index.php') ?>">← Volver</a></p></div></div>
