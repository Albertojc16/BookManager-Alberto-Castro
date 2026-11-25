# BookManager

Proyecto final de Programación Orientada a Objetos. Es una aplicación web para administrar tiendas y títulos de una librería.

## Funcionalidades

- Crear, listar, editar y eliminar tiendas.
- Crear, listar, editar y eliminar títulos.
- Seleccionar la editorial de cada título desde un desplegable que lee la tabla `publicadores`.

## Tecnologías

PHP 8.3, PDO con consultas preparadas, MySQL, Bootstrap 5 y Docker.

## Base de datos

En una base MySQL vacía, importa estos archivos en este orden:

1. `database/dblibreria.sql` crea las tablas `tiendas`, `publicadores` y `titulos`.
2. `database/datos_iniciales.sql` agrega Editorial Caribe para probar el formulario de títulos.

Crea `config/local.php` con un arreglo PHP que contenga las claves `host`, `dbname`, `user` y `password`. En el entorno local de este proyecto, el host es `bookmanager-sql-test` y la base se llama `dblibreria`. El archivo de configuración local se excluye de Git.

## Abrir el proyecto en local

Si los contenedores ya están creados, inícialos con:

```bash
docker start bookmanager-sql-test bookmanager-web
```

Luego abre http://127.0.0.1:8000 en el navegador.