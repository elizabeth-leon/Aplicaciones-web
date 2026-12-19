<section class="card"><h2><?= $editar?'Editar cliente':'Registrar cliente' ?></h2>
<form method="post" class="fields"><?php csrf() ?><input type="hidden" name="accion" value="guardar_cliente"><input type="hidden" name="id" value="<?= e($editar['cliente_id']??0) ?>">
<?php foreach(['nombre'=>'Nombre','apellido'=>'Apellido','email'=>'Correo electrónico','telefono'=>'Teléfono'] as $key=>$label): ?><label><?= $label ?><input name="<?= $key ?>" type="<?= $key==='email'?'email':($key==='telefono'?'tel':'text') ?>" maxlength="<?= ['nombre'=>80,'apellido'=>80,'email'=>150,'telefono'=>25][$key] ?>" required value="<?= e($editar[$key]??'') ?>"></label><?php endforeach ?>
<div class="actions wide"><button class="primary">Guardar cliente</button><?php if($editar): ?><a class="button" href="?vista=clientes">Cancelar</a><?php endif ?></div></form></section>
<section class="card"><h2>Clientes registrados</h2><div class="table-wrap"><table><thead><tr><th>Nombre completo</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($clientes as $c): ?><tr><td><b><?= e($c['nombre'].' '.$c['apellido']) ?></b></td><td><?= e($c['email']) ?></td><td><?= e($c['telefono']) ?></td><td><div class="row-actions"><a class="button small" href="?vista=clientes&editar=<?= $c['cliente_id'] ?>">Editar</a><form method="post" onsubmit="return confirm('¿Retirar este cliente? Si tiene órdenes finalizadas o canceladas, se conservará su historial.')"><?php csrf() ?><input type="hidden" name="accion" value="eliminar_cliente"><input type="hidden" name="id" value="<?= $c['cliente_id'] ?>"><button class="danger small">Eliminar</button></form></div></td></tr><?php endforeach ?>
<?php if(!$clientes): ?><tr><td colspan="4" class="empty">No hay clientes registrados.</td></tr><?php endif ?>
</tbody></table></div></section>

<?php if($clientesInactivos): ?>
<section class="card"><h2>Clientes inactivos</h2>
<div class="table-wrap"><table><thead><tr><th>Nombre completo</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($clientesInactivos as $c): ?><tr><td><?= e($c['nombre'].' '.$c['apellido']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['telefono']) ?></td><td><form method="post"><?php csrf() ?><input type="hidden" name="accion" value="reactivar_cliente"><input type="hidden" name="id" value="<?= (int)$c['cliente_id'] ?>"><button class="small">Reactivar</button></form></td></tr><?php endforeach ?>
</tbody></table></div></section>
<?php endif ?>
