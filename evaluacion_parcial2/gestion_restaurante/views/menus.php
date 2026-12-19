<?php $gestion = !empty($_GET['gestion']) || !empty($_GET['editar']); ?>
<div class="menu-toolbar"><div class="menu-tabs">
<a class="<?= !$gestion?'selected':'' ?>" href="?vista=menus">Carta de platos</a><a class="<?= $gestion?'selected':'' ?>" href="?vista=menus&gestion=1">Administrar menús</a>
</div><?php if(!$gestion): ?><a class="button" href="#carrito">🛒 Carrito <span id="cart-badge">0</span></a><?php endif ?></div>
<?php if ($gestion): require __DIR__.'/administrar_menus.php'; else: ?>
<div class="menu-shop" id="carta">
<div class="food-grid">
<?php
$imagenes=['yaguarlocro'=>'yaguarlocro.jpg','churrasco'=>'churrasco.jpg','fritada'=>'fritada.jpg','jugo de mora'=>'jugo-mora.jpg','locro de papa'=>'locro-papa.jpg','seco de pollo'=>'seco-pollo.jpg','encebollado'=>'encebollado.jpg','ceviche de camarón'=>'ceviche-camaron.jpg','ceviche de camaron'=>'ceviche-camaron.jpg'];
$disponibles=array_values(array_filter($menus,fn($m)=>$m['disponible']));
$ordenCarta=['yaguarlocro'=>0,'churrasco'=>1,'fritada'=>2,'jugo de mora'=>3,'locro de papa'=>4,'seco de pollo'=>5,'encebollado'=>6,'ceviche de camarón'=>7,'ceviche de camaron'=>7];
usort($disponibles,fn($a,$b)=>($ordenCarta[strtolower(trim($a['nombre']))]??99)<=>($ordenCarta[strtolower(trim($b['nombre']))]??99));
foreach($disponibles as $m):
$imagen=$imagenes[strtolower(trim($m['nombre']))]??null;
?>
<article class="food-card">
<?php if($imagen): ?><img src="assets/<?= e($imagen) ?>" alt="<?= e($m['nombre']) ?>" loading="lazy"><?php else: ?><div class="food-no-image" aria-label="Sin fotografía">Sin fotografía</div><?php endif ?>
<div class="food-info"><h2><?= e($m['nombre']) ?></h2><p><?= e($m['descripcion']) ?></p>
<div class="food-price"><strong><?= dinero($m['precio']) ?></strong><button type="button" class="primary add-cart" data-id="<?= (int)$m['menu_id'] ?>" data-name="<?= e($m['nombre']) ?>" data-price="<?= e($m['precio']) ?>">🛒 Agregar</button></div></div>
</article>
<?php endforeach ?>
<?php if(!$disponibles): ?><p class="empty">No hay platos disponibles. Regístralos en <a href="?vista=menus&gestion=1">Administrar menús</a>.</p><?php endif ?>
</div>
<section class="card shopping-cart" id="carrito"><h2>🛒 Mi pedido <span id="cart-count" class="cart-count">0</span></h2>
<form id="cart-form" method="post" action="?vista=menus#carrito"><?php csrf() ?><input type="hidden" name="accion" value="crear_orden">
<label>Cliente<select required name="cliente_id"><option value="">Seleccionar cliente</option><?php foreach($clientes as $c): ?><option value="<?= (int)$c['cliente_id'] ?>"><?= e($c['nombre'].' '.$c['apellido']) ?></option><?php endforeach ?></select></label>
<?php if(!$clientes): ?><p><a href="?vista=clientes">Registra un cliente</a> para confirmar el pedido.</p><?php endif ?>
<div id="cart-items" aria-live="polite"><p class="cart-empty">El carrito está vacío.</p></div>
<div id="cart-fields"></div>
<div class="cart-total"><span>Total</span><strong id="cart-total">$0.00</strong></div>
<button class="primary confirm-cart" type="submit" id="confirm-order" disabled>Confirmar pedido</button>
</form>
</section>
</div>
<script src="assets/carrito.js" defer></script>
<?php endif ?>
