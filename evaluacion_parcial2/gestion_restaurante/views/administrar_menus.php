<section class="card"><h2><?= $editar?'Editar menú':'Registrar menú' ?></h2>
<form method="post" class="fields">
<?php csrf() ?><input type="hidden" name="accion" value="guardar_menu"><input type="hidden" name="id" value="<?= e($editar['menu_id']??0) ?>">
<label>Nombre<input name="nombre" maxlength="100" required value="<?= e($editar['nombre']??'') ?>"></label>
<label>Precio ($)<input name="precio" type="number" min="0" max="99999999.99" step="0.01" required value="<?= e($editar['precio']??'') ?>"></label>
<label class="wide">Descripción<textarea name="descripcion" maxlength="255" required><?= e($editar['descripcion']??'') ?></textarea></label>
<label class="check"><input type="checkbox" name="disponible" <?= (!$editar||$editar['disponible'])?'checked':'' ?>> Disponible para órdenes</label>
<div class="actions"><button class="primary">Guardar menú</button><?php if($editar): ?><a class="button" href="?vista=menus&gestion=1">Cancelar</a><?php endif ?></div>
</form></section>
<section class="card"><h2>Menús registrados</h2><div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Disponibilidad</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($menus as $m): ?><tr><td><b><?= e($m['nombre']) ?></b></td><td><?= e($m['descripcion']) ?></td><td><?= dinero($m['precio']) ?></td><td><span class="pill <?= $m['disponible']?'yes':'no' ?>"><?= $m['disponible']?'Disponible':'No disponible' ?></span></td><td><div class="row-actions"><a class="button small" href="?vista=menus&gestion=1&editar=<?= $m['menu_id'] ?>">Editar</a><form method="post" onsubmit="return confirm('¿Eliminar este menú?')"><?php csrf() ?><input type="hidden" name="accion" value="eliminar_menu"><input type="hidden" name="id" value="<?= $m['menu_id'] ?>"><button class="danger small">Eliminar</button></form></div></td></tr><?php endforeach ?>
<?php if(!$menus): ?><tr><td colspan="5" class="empty">No hay menús registrados.</td></tr><?php endif ?>
</tbody></table></div></section>
