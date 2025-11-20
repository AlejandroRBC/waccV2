# Sistema de Costumbres Andinas (MVC PHP)

Proyecto MVC en PHP + MySQL con Bootstrap 5 (componentes completos).

## Requisitos
- PHP 7.4+ with PDO MySQL
- MySQL / MariaDB
- Composer (opcional)

## Estructura
- index.php (front controller)
- controllers/, models/, views/
- assets/css, assets/js
- db/schema.sql (creación de tablas)

## Instalación rápida
1. Crear la base de datos en MySQL y ejecutar `db/schema.sql`.
2. Editar `config/config.php` con tus credenciales MySQL.
3. Copiar el proyecto al servidor web (htdocs / www).
4. Acceder a `http://tu-servidor/sistema_costumbres_andinas/index.php`.

## Notas
- El proyecto usa PDO para conexiones seguras.
- LocalStorage/SessionStorage y Cookies se usan para mejorar UX (ver assets/js/storage.js).
