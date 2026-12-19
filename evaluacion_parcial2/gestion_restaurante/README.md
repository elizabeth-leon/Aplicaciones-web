# Universidad Regional Autónoma de Los Andes
## Carrera de Ingeniería de Software
### Evaluación Parcial 2

**Asignatura:** Aplicaciones Web  
**Estudiante:** Sarita Elizabeth León Aguiar  
**Semestre:** Sexto  

---

# Sistema de Gestión de Restaurantes - LA FOGATA

## Descripción

LA FOGATA es un sistema web desarrollado para gestionar los menús,
clientes y órdenes de un restaurante dedicado a la preparación
de platos típicos del Ecuador.

El sistema permite registrar, consultar, editar y eliminar
información, así como realizar pedidos mediante un carrito
de compras y consultar el estado de las órdenes.

## Tecnologías utilizadas

- PHP: desarrollo de la lógica del sistema.
- MySQL: almacenamiento y gestión de datos.
- HTML5: estructura de las páginas web.
- CSS3: diseño y estilos de la interfaz.
- JavaScript: interactividad y funcionamiento del carrito de compras.
- MAMP: entorno de desarrollo local.
- Visual Studio Code: editor de código.

## Arquitectura

El sistema se desarrolló bajo el patrón Modelo-Vista-Controlador
(MVC), que permite organizar el código separando la lógica del
sistema, la interfaz de usuario y el acceso a la base de datos.

## Funcionalidades

- Gestión de menús y disponibilidad de platos.
- Registro y administración de clientes.
- Creación de órdenes mediante un carrito de compras.
- Cálculo automático del total de los pedidos.
- Actualización del estado de las órdenes.
- Consulta del historial de pedidos.

## Base de datos

La base de datos se denomina restaurante y está conformada
por las siguientes tablas:

- Menus
- Clientes
- Ordenes
- DetallesOrden