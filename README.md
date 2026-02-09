# CRUD Productos - PHP MVC con Docker

Aplicación web en PHP bajo arquitectura **MVC** para gestionar un catálogo de productos (Crear, Leer, Actualizar, Eliminar), con **Docker** (PHP 8.2 + Apache y MySQL 8).

## Requisitos

- [Docker](https://www.docker.com/get-started) y Docker Compose

## Ejecutar con Docker en WSL (recomendado en Windows)

Si tienes Docker instalado en WSL, puedes migrar el proyecto allí y ejecutarlo:

1. Abre una terminal **WSL** (Ubuntu, etc.).

2. Ejecuta el script de migración (desde la ruta del proyecto en Windows):
   ```bash
   cd /mnt/c/Users/crist/Desktop/Projects/tienda-crud-mvc
   chmod +x migrate-to-wsl.sh
   ./migrate-to-wsl.sh
   ```
   Esto copia el proyecto a `~/projects/tienda-crud-mvc` y levanta los contenedores.

3. O copia manualmente y levanta Docker:
   ```bash
   mkdir -p ~/projects
   cp -r /mnt/c/Users/crist/Desktop/Projects/tienda-crud-mvc ~/projects/
   cd ~/projects/tienda-crud-mvc
   docker compose up -d --build
   ```

4. Abre en el navegador: **http://localhost:8080**

5. Para parar:
   ```bash
   cd ~/projects/tienda-crud-mvc
   docker compose down
   ```

## Cómo ejecutar (sin WSL)

1. Clonar o entrar en el proyecto:
   ```bash
   cd tienda-crud-mvc
   ```

2. Levantar los contenedores:
   ```bash
   docker compose up -d --build
   ```

3. Abrir en el navegador:
   - **App:** [http://localhost:8080](http://localhost:8080)
   - La base de datos se crea e inicializa automáticamente con la tabla y 5 productos de ejemplo.

4. Parar:
   ```bash
   docker compose down
   ```

## Estructura del proyecto

```
tienda-crud-mvc/
├── config/          # Conexión a la base de datos
├── controllers/     # Controladores (ProductoController)
├── models/          # Modelos (Producto)
├── views/           # Vistas (layout, productos: index, form, show, confirmDelete)
├── public/          # Punto de entrada (index.php, .htaccess)
├── database.sql     # Estructura y datos de ejemplo
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Rutas (enrutamiento)

Desde `public/index.php` (front controller):

| URL | Acción |
|-----|--------|
| `?controller=producto&action=index` | Listar productos |
| `?controller=producto&action=create` | Formulario crear |
| `?controller=producto&action=store` | Guardar (POST) |
| `?controller=producto&action=show&id=N` | Ver detalle |
| `?controller=producto&action=edit&id=N` | Formulario editar |
| `?controller=producto&action=update&id=N` | Actualizar (POST) |
| `?controller=producto&action=confirmDelete&id=N` | Confirmar eliminación |
| `?controller=producto&action=delete&id=N` | Eliminar (POST) |

## Base de datos

- **Base de datos:** `tienda`
- **Tabla:** `productos` (id, nombre, descripcion, precio, stock, created_at)
- El archivo `database.sql` incluye la estructura y 5 productos de ejemplo. En Docker se ejecuta al iniciar el contenedor MySQL por primera vez.

## Validaciones

- **nombre:** obligatorio, mínimo 3 caracteres
- **precio:** obligatorio, mayor que 0
- **stock:** entero no negativo

Los errores se muestran en la vista del formulario.

## Eliminación

Antes de borrar un producto se muestra una vista de confirmación (`confirmDelete`) con el nombre del producto y botones "Sí, eliminar" y "Cancelar".
# tienda-crud-php
