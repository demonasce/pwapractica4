<?php require_once __DIR__.'/lib/helpers.php'; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistema de Calificaciones</title><link rel="stylesheet" href="<?= url('/public/css/styles.css') ?>"></head><body>
<div class="container"><div class="card">
<div style="display:flex;align-items:center;justify-content:space-between">
<h1>📚 Sistema de Calificaciones</h1>
<div><?php if(is_logged_in()): ?><span style="color:#94a3b8;margin-right:8px">Hola, <?=h(current_user()['nombre'])?> (rol <?=h(current_user()['rol'])?>)</span><a class="btn" href="<?= url('/auth/logout.php') ?>">Salir</a><?php else: ?><a class="btn primary" href="<?= url('/auth/login.php') ?>">Ingresar</a><?php endif; ?></div>
</div>
<nav><a class="btn" href="<?= url('/index.php') ?>">Inicio</a><?php if(is_teacher()): ?><a class="btn" href="<?= url('/teacher/subjects.php') ?>">Asignaturas</a><a class="btn" href="<?= url('/teacher/places.php') ?>">Lugares</a><a class="btn" href="<?= url('/teacher/assign.php') ?>">Asignar estudiantes</a><a class="btn" href="<?= url('/teacher/grades.php') ?>">Ingresar notas</a><?php endif; ?><?php if(is_student()): ?><a class="btn" href="<?= url('/student/grades.php') ?>">Mis notas</a><?php endif; ?></nav>
<hr><?php if(!is_logged_in()): ?><p>Bienvenido. Inicie sesión para continuar.</p><?php else: ?><?php if(is_teacher()): ?><div class="row"><div class="col"><div class="card"><h2>Acciones rápidas (Docente)</h2><p><a href="<?= url('/teacher/subjects.php') ?>">➕ Crear/gestionar asignaturas</a></p><p><a href="<?= url('/teacher/places.php') ?>">➕ Crear/gestionar lugares</a></p><p><a href="<?= url('/teacher/assign.php') ?>">👥 Asignar estudiantes</a></p><p><a href="<?= url('/teacher/grades.php') ?>">✏️ Ingresar calificaciones</a></p></div></div></div><?php else: ?><div class="card"><h2>Panel del estudiante</h2><p>Consulte <a href="<?= url('/student/grades.php') ?>">sus calificaciones</a>.</p></div><?php endif; ?><?php endif; ?>
<footer style="margin-top:12px;color:#94a3b8">© <?=date('Y')?> PW Avanzada • Demo educativo</footer>
</div></div></body></html>
