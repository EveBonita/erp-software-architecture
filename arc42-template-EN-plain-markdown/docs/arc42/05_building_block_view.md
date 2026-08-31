# 5. Building Block View

La arquitectura propuesta utiliza una estructura monolítica sencilla compuesta por una aplicación web, una API que contiene la lógica de negocio y una base de datos PostgreSQL.

## Diagrama de Contenedores

![Diagrama de Contenedores](./docs/images/c2_containers.png)

### Aplicación Web

Permite a los usuarios interactuar con el sistema ERP mediante una interfaz web.

### API Monolítica

Gestiona la lógica de negocio de los diferentes módulos del ERP.

### Base de Datos

Almacena la información de productos, proveedores, compras, facturas, empleados y demás procesos del sistema.

## Modelo Entidad-Relación del Módulo de Compras

El siguiente modelo representa las principales entidades relacionadas con el proceso de compras, incluyendo productos, proveedores, compras y sus respectivos detalles.

![Modelo Entidad-Relación](./docs/images/mer_compras.png)