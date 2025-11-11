<?php require_once __DIR__.'/../lib/helpers.php'; require_login(); if(!is_teacher()) redirect('/index.php');
$msg=null;$err=null; $students=db()->query('SELECT id,nombre,email FROM usuarios WHERE rol=2 ORDER BY nombre')->fetchAll();
$subjects=db()->query('SELECT id,nombre FROM asignaturas ORDER BY nombre')->fetchAll(); $places=db()->query('SELECT id,nombre FROM lugares ORDER BY nombre')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){ $usuario_id=(int)($_POST['usuario_id']??0); $asig_id=(int)($_POST['asignatura_id']??0); $lugar_id=(int)($_POST['lugar_id']??0);
  if($usuario_id && $asig_id && $lugar_id){ $d=audit_fill_create(['usuario_id'=>$usuario_id,'asignatura_id'=>$asig_id,'lugar_id'=>$lugar_id]);
    $st=db()->prepare('INSERT INTO asignaturas_estudiante (lugar_id,asignatura_id,usuario_id,usuario_id_creacion,fecha_creacion,hora_creacion) VALUES (?,?,?,?,?,?)');
    $st->execute([$d['lugar_id'],$d['asignatura_id'],$d['usuario_id'],$d['usuario_id_creacion'],$d['fecha_creacion'],$d['hora_creacion']]); $msg='Estudiante asignado.'; }
  else $err='Complete todos los campos.'; }
$asignados=db()->query('SELECT ae.id, u.nombre as estudiante, u.email, a.nombre as asignatura, l.nombre as lugar FROM asignaturas_estudiante ae JOIN usuarios u ON u.id=ae.usuario_id JOIN asignaturas a ON a.id=ae.asignatura_id JOIN lugares l ON l.id=ae.lugar_id ORDER BY ae.id DESC')->fetchAll(); ?>
<link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>"><div class="container"><div class="card"><h1>Asignar estudiantes</h1>
<?php if($msg): ?><div class="flash"><?=h($msg)?></div><?php endif; ?><?php if($err): ?><div class="error"><?=h($err)?></div><?php endif; ?>
<form method="post" class="row">
<div class="col"><label>Estudiante</label><select class="select" name="usuario_id" required><option value="">Seleccione…</option><?php foreach($students as $s): ?><option value="<?=$s['id']?>"><?=h($s['nombre'])?> (<?=h($s['email'])?>)</option><?php endforeach; ?></select></div>
<div class="col"><label>Asignatura</label><select class="select" name="asignatura_id" required><option value="">Seleccione…</option><?php foreach($subjects as $s): ?><option value="<?=$s['id']?>"><?=h($s['nombre'])?></option><?php endforeach; ?></select></div>
<div class="col"><label>Lugar</label><select class="select" name="lugar_id" required><option value="">Seleccione…</option><?php foreach($places as $p): ?><option value="<?=$p['id']?>"><?=h($p['nombre'])?></option><?php endforeach; ?></select></div>
<div style="align-self:end"><button class="btn primary">Asignar</button></div></form>
<table class="table"><thead><tr><th>ID</th><th>Estudiante</th><th>Email</th><th>Asignatura</th><th>Lugar</th></tr></thead><tbody>
<?php foreach($asignados as $r): ?><tr><td><?=h($r['id'])?></td><td><?=h($r['estudiante'])?></td><td><?=h($r['email'])?></td><td><?=h($r['asignatura'])?></td><td><?=h($r['lugar'])?></td></tr><?php endforeach; ?></tbody></table>
<p><a href="<?= url('/index.php') ?>">← Volver</a></p></div></div>
