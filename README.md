# BookManager

## Descripción del proyecto

BookManager es una aplicación web desarrollada como proyecto final de Programación Orientada a Objetos, que permite gestionar las tiendas y los títulos de una librería mediante una base de datos MySQL.

El sistema utiliza la base de datos dblibreria proporcionada por el docente.

## Funcionalidades

### Gestión de tiendas

- Consultar las tiendas registradas.
- Agregar nuevas tiendas.
- Editar sus datos.
- Eliminar tiendas sin registros relacionados.
- Validar los campos de los formularios.

### Gestión de títulos

- Consultar el catálogo de libros.
- Registrar nuevos títulos.
- Editar los datos de los libros.
- Eliminar títulos sin registros relacionados.
- Seleccionar editoriales desde la base de datos.
- Validar precios, fechas e identificadores alfanuméricos.

## Tecnologías utilizadas

- PHP 8.3
- Programación Orientada a Objetos (POO)
- PDO y sentencias preparadas
- MySQL 8.4
- HTML5
- CSS3
- Bootstrap 5
- Apache
- Docker
- Git y GitHub

## Estructura del proyecto

```text
BookManager/
├── assets/
├── config/
│   ├── database.php
│   └── local.php
├── database/
│   └── dblibreria.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── models/
│   ├── Tienda.php
│   └── Titulo.php
├── views/
│   ├── tiendas/
│   │   ├── index.php
│   │   ├── crear.php
│   │   ├── editar.php
│   │   └── eliminar.php
│   └── titulos/
│       ├── index.php
│       ├── crear.php
│       ├── editar.php
│       └── eliminar.php
├── .gitignore
├── Dockerfile
├── index.php
└── README.md
```

## Base de datos

El proyecto utiliza la base de datos oficial dblibreria, compuesta por las siguientes tablas:

- autores
- biografias
- derechos
- descuento
- detalle_venta
- fotografias
- publicadores
- tiendas
- titulo_autor
- titulos
- ventas

Los módulos principales del sistema utilizan las tablas tiendas, titulos y publicadores.

Se incluye el archivo `database/dblibreria.sql` para importar la estructura y los registros originales proporcionados por el docente.

## Arquitectura

El proyecto utiliza clases PHP para gestionar la conexión a la base de datos y las operaciones CRUD.

- Database: establece la conexión mediante PDO.
- Tienda: gestiona las operaciones de las tiendas.
- Titulo: gestiona los libros y consulta las editoriales.
- Views: contiene los formularios y listados.
- Includes: contiene los componentes compartidos de la interfaz.

## Configuración local

Crear una base de datos llamada `dblibreria` e importar el archivo `database/dblibreria.sql` utilizando la codificación latin1 del archivo original.

Crear el archivo `config/local.php` con la siguiente estructura:

```php
<?php

return [
    'host' => 'bookmanager-oficial',
    'dbname' => 'dblibreria',
    'user' => 'bookmanager',
    'password' => 'TU_CONTRASEÑA'
];
```

El archivo local.php está excluido del repositorio mediante .gitignore.

Si los contenedores de Docker ya están configurados, iniciarlos ejecutando:

```bash
docker start bookmanager-oficial bookmanager-web
```

Acceder al sistema desde:

http://127.0.0.1:8000

## Despliegue

El proyecto está preparado para su publicación en InfinityFree utilizando PHP y MySQL.

## Autor

Alberto José Castro Moreno

Matrícula: 100580178

Licenciatura en Informática

Universidad Autónoma de Santo Domingo (UASD)