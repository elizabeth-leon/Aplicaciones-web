# Casos de prueba manuales

1. Crear y editar un menú, verificar el precio y disponibilidad en la carta.
2. Crear y editar un cliente; verificar que se puede seleccionarlo al confirmar una orden.
3. Agregar un Yaguarlocro ($3) y un Churrasco ($5): total $8.
4. Aumentar una unidad de Yaguarlocro: total $11.
5. Confirmar el pedido y comprobar el detalle y el estado Pendiente.
6. Cambiar estado a Entregada y verificar Inicio.
7. Intentar eliminar un menú asociado a órdenes: debe rechazarse. Para clientes, si existen órdenes pendientes o en preparación se impide retirarlos. Si todas están canceladas o entregadas, el cliente pasa a inactivo sin eliminar órdenes; probar también Reactivar.
8. Marcar un plato no disponible: no debe aparecer en la carta.

Realizar con Apache y MySQL activos.
