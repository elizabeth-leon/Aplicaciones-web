<section class="card" id="crear"><h2>Registrar orden</h2>
<?php $disponibles=array_filter($menus,fn($m)=>$m['disponible']); ?>
<?php if(!$clientes || !$disponibles): ?><p class="empty">Para registrar una orden necesitas al menos un <a href="?vista=clientes">cliente</a> y un <a href="?vista=menus">menú disponible</a>.</p><?php else: ?>
<form method="post" id="orden-form"><?php csrf() ?><input type="hidden" name="accion" value="crear_orden">
<label>Cliente<select name="cliente_id" required><option value="">Seleccionar cliente</option><?php foreach($clientes as $c): ?><option value="<?= $c['cliente_id'] ?>"><?= e($c['nombre'].' '.$c['apellido']) ?></option><?php endforeach ?></select></label>
<div class="table-wrap"><table><thead><tr><th>Menú</th><th>Precio unitario</th><th>Cantidad</th></tr></thead><tbody>
<?php foreach($disponibles as $m): ?><tr><td><b><?= e($m['nombre']) ?></b><small class="desc"><?= e($m['descripcion']) ?></small></td><td><?= dinero($m['precio']) ?></td><td><input class="qty" type="number" name="cantidad[<?= $m['menu_id'] ?>]" min="0" max="100" step="1" value="0" data-price="<?= e($m['precio']) ?>"></td></tr><?php endforeach ?>
</tbody></table></div>
<div class="order-total"><span>Total estimado <strong id="total">$0.00</strong></span><button class="primary">Registrar orden</button></div>
</form>
<script>
const formulario=document.getElementById('orden-form');
formulario.addEventListener('input',()=>{let total=0;document.querySelectorAll('.qty').forEach(x=>total+=Math.round(Number(x.dataset.price)*100)*(Number(x.value)||0));document.getElementById('total').textContent='$'+(total/100).toFixed(2)});
</script>
<?php endif ?></section>
<?php if($detalleOrden): ?><section class="card"><div class="row-actions"><h2>Detalle de orden #<?= $detalleOrden ?></h2><a href="?vista=ordenes">Cerrar detalle</a></div><div class="table-wrap"><table><thead><tr><th>Menú</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr></thead><tbody><?php foreach($detalles as $d): ?><tr><td><?= e($d['nombre']) ?></td><td><?= e($d['cantidad']) ?></td><td><?= dinero($d['precio_unitario']) ?></td><td><?= dinero($d['subtotal']) ?></td></tr><?php endforeach ?><?php if(!$detalles): ?><tr><td colspan="4" class="empty">Orden no encontrada.</td></tr><?php endif ?></tbody></table></div><div class="order-total">Total: <strong><?= dinero(array_sum(array_column($detalles,'subtotal'))) ?></strong></div></section><?php endif ?>
<section class="card"><h2>Historial de órdenes</h2><div class="table-wrap"><table><thead><tr><th>N.º</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Detalle</th></tr></thead><tbody>
<?php foreach($ordenes as $o): ?><tr><td>#<?= $o['orden_id'] ?></td><td><?= e($o['cliente']) ?></td><td><?= e($o['fecha']) ?></td><td><?= dinero($o['total']) ?></td><td><form method="post" class="row-actions"><?php csrf() ?><input type="hidden" name="accion" value="estado"><input type="hidden" name="id" value="<?= $o['orden_id'] ?>"><select aria-label="Estado de la orden" name="estado"><?php foreach(['Pendiente','En preparación','Entregada','Cancelada'] as $estado): ?><option <?= $o['estado']===$estado?'selected':'' ?>><?= e($estado) ?></option><?php endforeach ?></select><button class="small">Guardar</button></form></td><td><a class="button small" href="?vista=ordenes&detalle=<?= $o['orden_id'] ?>">Ver</a></td></tr><?php endforeach ?>
<?php if(!$ordenes): ?><tr><td colspan="6" class="empty">No hay órdenes registradas.</td></tr><?php endif ?></tbody></table></div></section>
