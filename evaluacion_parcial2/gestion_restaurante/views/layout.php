<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>LA FOGATA | Gestión de restaurantes</title><link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__.'/../public/assets/style.css') ?>"></head>
<body>
<div class="app">
<aside>
<a class="brand <?= $vista==='restaurante'?'brand-active':'' ?>" href="?vista=restaurante" <?= $vista==='restaurante'?'aria-current="page"':'' ?>><span class="brand-icon">LF</span> Restaurante</a>
<nav aria-label="Navegación principal">
<?php foreach(['inicio'=>'Inicio','menus'=>'Menús','clientes'=>'Clientes','ordenes'=>'Órdenes'] as $key=>$label): ?>
<a href="?vista=<?= $key ?>" class="<?= $vista===$key?'active':'' ?>" <?= $vista===$key?'aria-current="page"':'' ?>><?= e($label) ?></a>
<?php endforeach ?>
</nav>
</aside>
<main>
<header><h1><?= ['inicio'=>'Inicio','restaurante'=>'Restaurante','menus'=>'Menús','clientes'=>'Clientes','ordenes'=>'Órdenes'][$vista] ?></h1><a class="button primary" href="?vista=menus#carta">+ Nueva orden</a></header>
<?php if($mensaje): ?><div class="alert success"><?= e($mensaje) ?></div><?php endif ?>
<?php if($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif ?>
<?php require __DIR__.'/'.$vista.'.php'; ?>
</main>
</div>
</body>
</html>
