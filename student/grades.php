<?php require_once __DIR__.'/../lib/helpers.php'; require_login(); if(!is_student()) redirect('/index.php');
$uid=user_id(); $st=db()->prepare('SELECT a.nombre as asignatura, n.parcial, n.teoria, n.practica, n.fecha_creacion FROM notas n JOIN asignaturas a ON a.id=n.asignatura_id WHERE n.usuario_id=? ORDER BY a.nombre,n.parcial'); $st->execute([$uid]); $rows=$st->fetchAll(); ?>
<link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>"><div class="container"><div class="card"><h1>Mis calificaciones</h1>
<table class="table"><thead><tr><th>Asignatura</th><th>Parcial</th><th>Teoría</th><th>Práctica</th><th>Fecha</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?=h($r['asignatura'])?></td><td><?=h($r['parcial'])?></td><td><?=h(number_format((float)$r['teoria'],2))?></td><td><?=h(number_format((float)$r['practica'],2))?></td><td><?=h($r['fecha_creacion'])?></td></tr><?php endforeach; ?>
</tbody></table><p><a href="<?= url('/index.php') ?>">← Volver</a></p></div></div>
