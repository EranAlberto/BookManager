# BookManager

Proyecto final individual de Programación Web — ITLA.

**Estudiante:** Erán Alberto

BookManager permite gestionar las tiendas de distribución de una librería y su catálogo de títulos. El proyecto utiliza PHP 8, MySQL, PDO y la plantilla SB Admin 7.0.7 (Bootstrap 5), con ajustes propios de diseño y una copia local de Bootstrap para conservar la interfaz si no carga el CDN.

## 1. Instalación local (Windows)

1. Descomprime el ZIP en `C:\bookmanager` (o en una carpeta de tu preferencia). Abre esa carpeta en Visual Studio Code. Si al descomprimir queda `bookmanager\bookmanager`, abre la carpeta que contiene `index.php`.
2. Abre MySQL Workbench y conéctate a tu servidor local. Si ya tienes el SQL del profesor, impórtalo en una base de pruebas y comprueba su estructura antes de usar este proyecto. No sobrescribas una base existente. Este repositorio incluye `database/dblibreria.sql`, un esquema provisional con datos ficticios para arrancar en una base nueva. Para usarlo, ejecuta primero `CREATE DATABASE IF NOT EXISTS dblibreria CHARACTER SET utf8mb4; USE dblibreria;` en una base vacía; abre el archivo SQL desde Workbench, asegúrate de que `dblibreria` es el esquema seleccionado y ejecuta todo el archivo.
3. En PowerShell, dentro de la carpeta del proyecto, ejecuta `Copy-Item config/local.example.php config/local.php`. Abre `config/local.php` y coloca tu usuario y contraseña de MySQL. El archivo se excluye de Git. Cambia host o puerto solo si tu instalación usa otros valores.
4. Verifica que PHP esté disponible con `php -v` y `php -m`. Debe aparecer `pdo_mysql`. Si no tienes PHP, puedes instalar Laragon o XAMPP; no necesitas iniciar su MySQL si ya tienes otro servidor funcionando. Usa el PHP de ese paquete (por ejemplo, en XAMPP: `C:\xampp\php\php.exe -S localhost:8000`). Si `pdo_mysql` no aparece, habilita la extensión en el `php.ini` correspondiente y vuelve a comprobar.
5. Desde la terminal abierta en el proyecto, ejecuta `php -S localhost:8000`. Mantén la terminal abierta y visita `http://localhost:8000`. No uses Live Server: no interpreta PHP.

## 2. Estructura

- `config/database.php`: clase Database, conexión PDO y configuración.
- `config/app.php`: nombre de la aplicación y estudiante (editable).
- `models/`: Tienda, Titulo y Validation, con lógica de negocio.
- `views/tiendas/` y `views/titulos/`: listado, creación, edición y eliminación.
- `includes/`: funciones comunes, protección CSRF, encabezado y pie.
- `assets/`: estilos y JavaScript de navegación/búsqueda.
- `database/`: SQL provisional, sin CREATE DATABASE ni USE, para importar también en el servidor remoto.
- `tests/`: pruebas de validaciones y de integración con MySQL.

## 3. Comprobación del esquema original

En Workbench ejecuta: `USE dblibreria; SHOW CREATE TABLE tiendas; SHOW CREATE TABLE titulos; SHOW CREATE TABLE publicadores;`. Si ya existe una base oficial, no importes encima el esquema provisional. Los modelos esperan estos campos:

- tiendas: id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos.
- titulos: id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato.
- publicadores: id_pub, nombre_pub.

Si los tipos, tamaños, nombres, obligatoriedad o relaciones son diferentes, adapta los modelos, validaciones y formularios antes de entregar. Los códigos se asignan manualmente y no se editan posteriormente para preservar relaciones.

## 4. Pruebas

Ejecuta `php tests/validaciones.php`. Usa un PDO simulado, no requiere MySQL y comprueba validaciones y parámetros de las consultas.

Ejecuta `php tests/integracion.php` con una base de pruebas configurada y editoriales cargadas. Prueba crear, leer, editar y borrar ambos tipos de registro y revierte la transacción si las tablas son InnoDB. No la ejecutes sobre la base oficial de producción.

En el navegador: crea una tienda con código T003, edítala y elimínala. Crea un libro con código L00004, editorial seleccionada, precio válido y fecha; edítalo y elimínalo. Verifica que un precio negativo y nombre vacío sean rechazados. Toma capturas reales del inicio, listados, formularios y resultados.

## 5. GitHub

Crea un repositorio vacío llamado `bookmanager` en tu cuenta de GitHub. No inicialices README desde GitHub. Abre una terminal en el proyecto y ejecuta:

```powershell
git init
git add .
git status --short
git commit -m "Proyecto final BookManager"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bookmanager.git
git push -u origin main
```

Reemplaza `TU_USUARIO` por tu usuario real. Comprueba que `config/local.php` no aparezca entre los archivos del repositorio. Si Git pide tu identidad, configura `git config user.name "Erán Alberto"` y `git config user.email "TU_CORREO"` antes del commit. Nunca publiques tus contraseñas.

## 6. InfinityFree

1. Crea una cuenta en https://www.infinityfree.com/ y elige un subdominio disponible.
2. Abre la cuenta de hosting y entra a **MySQL Databases**. Crea la base de datos. Anota el nombre completo asignado, el host MySQL, el usuario, la contraseña de hosting/base de datos y el puerto indicado (normalmente 3306).
3. Abre phpMyAdmin desde InfinityFree. Selecciona la base creada e importa el SQL oficial ajustado o el esquema provisional si estás haciendo una prueba. Si el SQL contiene `CREATE DATABASE` o `USE dblibreria`, quita esas instrucciones en una copia antes de importarlo; utiliza la base asignada por el hosting. Conserva las relaciones necesarias.
4. Abre File Manager y entra a `htdocs` de ese dominio. Sube el contenido de `bookmanager`: `assets`, `config`, `models`, `includes`, `views` e `index.php`. No subas `.git`, `tests`, `database` ni el ZIP. Si existe un index.html de bienvenida que interfiere, retíralo.
5. En el servidor, edita `config/local.php` (o crea una copia de `config/local.example.php` con ese nombre). Usa las credenciales remotas. No uses `localhost` salvo que tu proveedor lo indique. No cambies tu copia local para poder seguir trabajando en tu computadora.
6. Abre la URL pública, comprueba el menú y crea, edita y elimina registros de prueba. Toma capturas reales del panel, phpMyAdmin y la aplicación. Usa solo datos ficticios: el CRUD es una demostración pública sin autenticación, como en el enunciado; cualquier visitante puede modificar los registros. No la utilices para información real o privada.
7. Completa el borrador de informe con tus enlaces y capturas. Exporta a PDF y entrega según el aula virtual.

## Referencias

- SB Admin: https://startbootstrap.com/template/sb-admin (MIT).
- Bootstrap 5: https://getbootstrap.com/ (MIT).
- PDO: https://www.php.net/manual/es/book.pdo.php
- InfinityFree: https://forum.infinityfree.com/t/how-to-migrate-your-website-to-infinityfree/49315/

## Aplicación publicada

https://bookmanagereran.22web.org
