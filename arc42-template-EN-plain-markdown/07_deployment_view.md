# 7. Vista de despliegue

## 7.1 Introducción

El sistema ERP puede ser desplegado utilizando una arquitectura cliente-servidor, donde los usuarios acceden a la aplicación mediante un navegador web.

La solución está compuesta por tres elementos principales:

1. Cliente web.
2. Servidor de aplicación.
3. Servidor de base de datos.

## 7.2 Componentes de despliegue

### Cliente web

El usuario accede al sistema mediante un navegador web desde un computador u otro dispositivo compatible.

El cliente web ejecuta la aplicación desarrollada con React y permite interactuar con los diferentes módulos del ERP.

### Servidor de aplicación

El servidor de aplicación ejecuta el backend desarrollado con Java y Spring Boot.

Este componente recibe las solicitudes realizadas desde el frontend, procesa las reglas de negocio y consulta o modifica la información almacenada en la base de datos.

### Servidor de base de datos

El servidor de base de datos ejecuta PostgreSQL y almacena de manera persistente la información del sistema ERP.

Entre los datos almacenados se encuentran productos, proveedores, órdenes de compra, facturas, inventario y demás información de los módulos del sistema.

## 7.3 Flujo de despliegue

El flujo general de comunicación es:

Usuario → Aplicación web → API del ERP → Base de datos PostgreSQL

La aplicación web se comunica con la API mediante HTTPS y la API se comunica con PostgreSQL para realizar las operaciones de lectura y escritura de información.

## 7.4 Consideraciones

En un ambiente productivo se podrían incorporar mecanismos adicionales como:

- Balanceo de carga.
- Copias de seguridad de la base de datos.
- Monitoreo del sistema.
- Control de acceso y autenticación.
- Cifrado de las comunicaciones.
- Escalabilidad de los servidores.

Estas características no se desarrollan en detalle dentro del alcance de este taller.