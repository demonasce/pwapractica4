<?php require_once __DIR__.'/../lib/helpers.php'; require_login(); if(!is_teacher()) redirect('/index.php');
$msg=null;$err=null; if($_SERVER['REQUEST_METHOD']==='POST'){ $nombre=trim($_POST['nombre']??''); $obs=trim($_POST['obs']??''); if($nombre){
$d=audit_fill_create(['nombre'=>$nombre,'obs'=>$obs?:null]); $st=db()->prepare('INSERT INTO asignaturas (nombre,obs,usuario_id_creacion,fecha_creacion,hora_creacion) VALUES (?,?,?,?,?)');
$st->execute([$d['nombre'],$d['obs'],$d['usuario_id_creacion'],$d['fecha_creacion'],$d['hora_creacion']]); $msg='Asignatura creada.';} else $err='Ingrese el nombre.';}
$rows=db()->query('SELECT * FROM asignaturas ORDER BY id DESC')->fetchAll(); ?>
<link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>"><div class="container"><div class="card"><h1>Asignaturas</h1>
<?php if($msg): ?><div class="flash"><?=h($msg)?></div><?php endif; ?><?php if($err): ?><div class="error"><?=h($err)?></div><?php endif; ?>
<form method="post" class="row"><div class="col"><input class="input" name="nombre" placeholder="Nombre de la asignatura"></div><div class="col"><input class="input" name="obs" placeholder="Observaciones (opcional)"></div><div><button class="btn primary">Crear</button></div></form>
<table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Obs</th></tr></thead><tbody><?php forEach($rows as $r): ?><tr><td><?=h($r['id'])?></td><td><?=h($r['nombre'])?></td><td><?=h($r['obs'])?></td></tr><?php endforeach; ?></tbody></table>
<p><a href="<?= url('/index.php') ?>">← Volver</a></p></div></div>
