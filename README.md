# Catálogo de Productos - CRUD en Laravel

Aplicación web desarrollada en Laravel para la gestión de un catálogo de productos con las 4 operaciones básicas (Create, Read, Update y Delete).

## Requisitos
- PHP 8.2 o superior
- Composer
- SQLite (habilitado en PHP)

## Instalación y despliegue local
```bash
git clone https://github.com/israelbedo/CRUD-laravel-prueba.git
cd prueba
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve