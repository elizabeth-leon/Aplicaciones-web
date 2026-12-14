
## Sistema de Facturación con Angular, PHP y MySQL

Se desarrolló un sistema web de facturación que permite consultar las facturas registradas en una base de datos MySQL, visualizar su información y generar reportes en formato PDF mediante la biblioteca jsPDF.

La aplicación cuenta con una interfaz desarrollada en Angular que facilita la consulta de facturas, la visualización de sus detalles, así como la **descarga e impresión de los reportes directamente desde el navegador**. Cada factura presenta los datos de la empresa y del cliente, productos, cantidades, precios, descuentos, IVA del 15 %, valor total y forma de pago.

### Tecnologías utilizadas

- **Angular:** desarrollo de la interfaz del sistema de facturación.
- **TypeScript:** programación de componentes, servicios y funcionalidades.
- **HTML y CSS:** estructura y diseño de las páginas web.
- **PHP:** desarrollo de la API REST para consultar la información.
- **MySQL:** almacenamiento de clientes, productos y facturas.
- **jsPDF:** generación y descarga de facturas en formato PDF desde el navegador.
- **JavaScript (`window.print()`):** impresión de los reportes directamente desde el navegador.
- **MAMP:** ejecución local de los servicios Apache y MySQL.