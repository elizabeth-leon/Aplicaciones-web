
## Sistema de Inicio de Sesión con Angular y .NET

Para la **Tarea 1 de la Semana 6** de la asignatura **Aplicaciones Web**, se desarrolló un sistema de inicio de sesión que permite ingresar con un usuario y contraseña, validar las credenciales desde el backend y guardar el nombre del usuario en LocalStorage.

El sistema también permite proteger el acceso al panel, mostrar mensajes cuando las credenciales son incorrectas y cerrar la sesión, eliminando el nombre almacenado en el navegador.

### Tecnologías utilizadas

- **Angular:** desarrollo de la interfaz de inicio de sesión.
- **TypeScript:** programación de componentes, servicios y validaciones.
- **HTML y CSS:** estructura y diseño de la aplicación.
- **ASP.NET Core (.NET):** desarrollo de la API REST para validar las credenciales y gestionar las sesiones.
- **LocalStorage:** almacenamiento del nombre del usuario.
- **Cookies:** manejo de la sesión del usuario.

### Funcionalidades

- **Iniciar sesión:** ingresar al sistema mediante un usuario y contraseña.
- **Validar credenciales:** comprobar los datos ingresados mediante la API desarrollada en .NET.
- **Guardar el usuario:** almacenar el nombre en LocalStorage después de iniciar sesión.
- **Proteger rutas:** evitar el acceso al panel cuando no existe una sesión válida.
- **Validar el formulario:** mostrar mensajes cuando faltan datos o las credenciales son incorrectas.
- **Cerrar sesión:** finalizar la sesión y eliminar el nombre guardado en LocalStorage.

### Credenciales de prueba

Para comprobar el funcionamiento del sistema, se pueden utilizar las siguientes credenciales:

- **Usuario:** `demo`
- **Contraseña:** `clavedemo123`

Estas credenciales son únicamente para realizar pruebas del inicio de sesión.

### Configuración y ejecución

**1. Backend .NET**

Abrir una terminal en la carpeta `backend/LoginApi` y ejecutar:

```powershell
$env:LOGIN_USER = 'demo'
$env:LOGIN_PASSWORD = 'clavedemo123'
dotnet run --launch-profile LoginApi
```

El backend estará disponible en `http://localhost:5088`.

**2. Frontend Angular**

Abrir otra terminal en la carpeta `frontend/login-angular` y ejecutar:

```powershell
npm.cmd install
npm.cmd start
```

Ingresar desde el navegador a `http://localhost:4200/ingresar` para probar el sistema.