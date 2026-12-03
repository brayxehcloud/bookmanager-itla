# BookManager

Proyecto final individual de Programación Web. Permite registrar, consultar, editar y eliminar tiendas y títulos. Cada libro se vincula a una editorial del catálogo.

## Instalación local

1. Utiliza PHP 8.x con las extensiones pdo_mysql y mbstring, y un servidor MySQL.
2. Crea una base de datos vacía llamada `dblibreria` y selecciónala en phpMyAdmin. Importa `database/dblibreria.sql` en UTF-8.
3. Copia `config/local.example.php` a `config/local.php`. Completa el host, nombre de la base, usuario y contraseña de tu instalación. El archivo local está excluido de Git.
4. Desde la carpeta del proyecto, ejecuta `php -S localhost:8000` y abre <http://localhost:8000>.

El archivo SQL conserva los campos, claves primarias y registros de las tres tablas entregadas para el proyecto. Utiliza InnoDB y UTF-8. La importación inicial carga 7 tiendas, 18 títulos y 3 editoriales. Los códigos se guardan como texto para conservar ceros iniciales.

## Uso

En **Tiendas** o **Títulos**, selecciona la acción de crear, completa el formulario y guarda. Cada fila del listado incluye las opciones de edición y eliminación. El código identifica el registro durante toda su vida. La eliminación requiere confirmar el formulario.

En **Títulos**, el formulario obtiene las editoriales desde MySQL. Un precio vacío representa un valor desconocido. Un precio de cero representa un título gratuito.

## Organización

| Carpeta | Responsabilidad |
| --- | --- |
| config | Abre la conexión PDO a MySQL y carga las credenciales de la instalación. |
| models | Tienda y Titulo contienen las operaciones CRUD y sus consultas preparadas. |
| views | Listados, formularios y confirmaciones por módulo. |
| includes | Validación, sesión y elementos compartidos del dashboard. |
| assets | Bootstrap 5.3.3, licencia MIT y estilos del proyecto. |
| database | Esquema y registros iniciales de la práctica. |

La navegación y la distribución en columnas adaptan la plantilla Dashboard de Bootstrap. [Plantilla original](https://getbootstrap.com/docs/5.3/examples/dashboard/).

## Despliegue en InfinityFree

1. En la cuenta de hosting, crea una base MySQL e importa el SQL desde phpMyAdmin.
2. Copia a `htdocs` el archivo `index.php` y las carpetas `assets`, `config`, `includes`, `models` y `views`.
3. Crea `config/local.php` en el servidor con el formato del ejemplo y las credenciales de esa base. Usa el hostname y el nombre completo que muestra el panel.
4. Abre el subdominio asignado y prueba con un registro temporal en cada módulo. Comprueba que puedes editarlo, cancelar una eliminación y eliminarlo al confirmar.
