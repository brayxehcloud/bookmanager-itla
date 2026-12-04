# BookManager

Proyecto final de Programación Web del ITLA. Permite registrar, consultar, editar y eliminar libros y tiendas.

## Cómo ejecutarlo

Necesitas PHP 8 con `pdo_mysql` y `mbstring`, y un servidor MySQL.

1. Crea la base `dblibreria` e importa `database/dblibreria.sql`.
2. Copia `config/local.example.php` a `config/local.php` y completa los datos de conexión.
3. Desde la carpeta del proyecto, ejecuta `php -S localhost:8000` y abre <http://localhost:8000>.
