<?php require_once __DIR__.'/../lib/helpers.php'; require_login(); if(!is_teacher()) redirect('/index.php');
$msg=null;$err=null; $asignados=db()->query('SELECT ae.id,u.id as usuario_id,u.nombre as estudiante,a.id as asignatura_id,a.nombre as asignatura,l.nombre as lugar FROM asignaturas_estudiante ae JOIN usuarios u ON u.id=ae.usuario_id JOIN asignaturas a ON a.id=ae.asignatura_id JOIN lugares l ON l.id=ae.lugar_id ORDER BY u.nombre,a.nombre')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){ $usuario_id=(int)($_POST['usuario_id']??0); $asignatura_id=(int)($_POST['asignatura_id']??0); $parcial=(int)($_POST['parcial']??0);
$teoria=isset($_POST['teoria'])?(float)$_POST['teoria']:null; $practica=isset($_POST['practica'])?(float)$_POST['practica']:null; $obs=trim($_POST['obs']??'');
if($usuario_id&&$asignatura_id&&in_array($parcial,[1,2,3],true)){ $d=audit_fill_create(['asignatura_id'=>$asignatura_id,'usuario_id'=>$usuario_id,'parcial'=>$parcial,'teoria'=>$teoria,'practica'=>$practica,'obs'=>$obs?:null]);
$st=db()->prepare('INSERT INTO notas (asignatura_id,usuario_id,parcial,teoria,practica,obs,usuario_id_creacion,fecha_creacion,hora_creacion) VALUES (?,?,?,?,?,?,?,?,?)');
$st->execute([$d['asignatura_id'],$d['usuario_id'],$d['parcial'],$d['teoria'],$d['practica'],$d['obs'],$d['usuario_id_creacion'],$d['fecha_creacion'],$d['hora_creacion']]); $msg='Nota registrada.';} else $err='Complete todos los campos y seleccione el parcial (1,2,3).'; } ?>
<link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>"><div class="container"><div class="card"><h1>Ingreso de notas</h1>
<?php if($msg): ?><div class="flash"><?=h($msg)?></div><?php endif; ?><?php if($err): ?><div class="error"><?=h($err)?></div><?php endif; ?>
<form method="post" class="row">
<div class="col"><label>Estudiante</label><select class="select" name="usuario_id" required><option value="">Seleccione…</option><?php foreach($asignados as $a): ?><option value="<?=$a['usuario_id']?>"><?=h($a['estudiante'])?> — <?=h($a['asignatura'])?> (<?=h($a['lugar'])?>)</option><?php endforeach; ?></select></div>
<div class="col"><label>Asignatura</label><select class="select" name="asignatura_id" required><option value="">Seleccione…</option><?php $subjects=db()->query('SELECT id,nombre FROM asignaturas ORDER BY nombre')->fetchAll(); foreach($subjects as $s): ?><option value="<?=$s['id']?>"><?=h($s['nombre'])?></option><?php endforeach; ?></select></div>
<div class="col"><label>Parcial</label><select class="select" name="parcial" required><option value="">Seleccione…</option><option value="1">1er Parcial</option><option value="2">2do Parcial</option><option value="3">Mejoramiento</option></select></div>
<div class="col"><label>Teoría</label><input class="input" type="number" step="0.01" name="teoria" required></div>
<div class="col"><label>Práctica</label><input class="input" type="number" step="0.01" name="practica" required></div>
<div class="col"><label>Obs</label><input class="input" name="obs" placeholder="Opcional"></div>
<div style="align-self:end"><button class="btn primary">Guardar</button></div></form>
<hr><h2>Últimos registros</h2>
<table class="table"><thead><tr><th>ID</th><th>Estudiante</th><th>Asignatura</th><th>Parcial</th><th>Teoría</th><th>Práctica</th><th>Creación</th></tr></thead><tbody>
<?php $rows=db()->query('SELECT n.*,u.nombre as estudiante,a.nombre as asignatura FROM notas n JOIN usuarios u ON u.id=n.usuario_id JOIN asignaturas a ON a.id=n.asignatura_id ORDER BY n.id DESC LIMIT 20')->fetchAll();
foreach($rows as $r): ?><tr><td><?=h($r['id'])?></td><td><?=h($r['estudiante'])?></td><td><?=h($r['asignatura'])?></td><td><?=h($r['parcial'])?></td><td><?=h(number_format((float)$r['teoria'],2))?></td><td><?=h(number_format((float)$r['practica'],2))?></td><td><?=h($r['fecha_creacion'])?> <?=$r['hora_creacion']?></td></tr><?php endforeach; ?></tbody></table>
<p><a href="<?= url('/index.php') ?>">← Volver</a></p></div></div>
