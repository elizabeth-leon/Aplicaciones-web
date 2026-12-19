<div class="dashboard-banner"><img src="assets/portada.jpg" alt="Carne a la parrilla con papas doradas y verduras"></div>
<div class="stats" aria-label="Indicadores del restaurante">
<div class="card stat"><span>Menús registrados</span><strong><?= count($menus) ?></strong><a href="?vista=menus&gestion=1">Administrar menús →</a></div>
<div class="card stat"><span>Clientes</span><strong><?= count($clientes) ?></strong><a href="?vista=clientes">Administrar clientes →</a></div>
<div class="card stat"><span>Órdenes pendientes</span><strong><?= count(array_filter($ordenes,fn($o)=>$o['estado']==='Pendiente')) ?></strong><a href="?vista=ordenes">Ver órdenes →</a></div>
</div>
<section class="card"><div class="section-heading"><h2>Órdenes recientes</h2><a href="?vista=ordenes">Ver todas las órdenes →</a></div><div class="table-wrap"><table><thead><tr><th>Orden</th><th>Cliente</th><th>Estado</th><th>Total</th></tr></thead><tbody>
<?php foreach(array_slice($ordenes,0,5) as $o): ?><tr><td><a href="?vista=ordenes&detalle=<?= $o['orden_id'] ?>">#<?= $o['orden_id'] ?></a></td><td><?= e($o['cliente']) ?></td><td><span class="pill status-<?= ['Pendiente'=>'pending','En preparación'=>'preparing','Entregada'=>'delivered','Cancelada'=>'cancelled'][$o['estado']] ?? 'pending' ?>"><?= e($o['estado']) ?></span></td><td><?= dinero($o['total']) ?></td></tr><?php endforeach ?>
<?php if(!$ordenes): ?><tr><td colspan="4" class="empty">Todavía no hay órdenes registradas.</td></tr><?php endif ?>
</tbody></table></div></section>
