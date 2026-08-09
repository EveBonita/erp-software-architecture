# 2. Restricciones de arquitectura

## 2.1 Introducción

Para el diseño del sistema ERP se establecen una serie de decisiones y restricciones tecnológicas que permiten definir una arquitectura simple, mantenible y adecuada para los objetivos del proyecto.

Para este taller se selecciona una **arquitectura monolítica**, debido a que permite centralizar la lógica de negocio en una única aplicación y facilita la implementación inicial del sistema.

## 2.2 Arquitectura seleccionada

Se utilizará una arquitectura monolítica compuesta principalmente por:

- Una aplicación web para la interacción con los usuarios.
- Una API monolítica encargada de la lógica de negocio.
- Una base de datos centralizada para almacenar la información.

La comunicación entre la aplicación web y la API se realizará mediante servicios REST utilizando JSON.

## 2.3 Tecnologías

### Frontend

Se utilizará **React** para desarrollar la aplicación web o Single-Page Application (SPA).

Responsabilidades principales:

- Presentar la información al usuario.
- Permitir el registro y consulta de información.
- Enviar solicitudes a la API.
- Mostrar los resultados y mensajes del sistema.

### Backend

Se utilizará **Java con Spring Boot** para desarrollar la API monolítica.

Responsabilidades principales:

- Procesar las solicitudes realizadas por los usuarios.
- Implementar las reglas de negocio.
- Validar la información recibida.
- Gestionar las operaciones relacionadas con los diferentes módulos del ERP.
- Comunicarse con la base de datos.

### Base de datos

Se utilizará **PostgreSQL** como sistema gestor de base de datos.

La base de datos almacenará información relacionada con:

- Productos.
- Proveedores.
- Órdenes de compra.
- Facturas.
- Inventario.
- Empleados.
- Activos fijos.
- Información utilizada para reportes y análisis.

## 2.4 Comunicación

La comunicación entre el frontend y el backend se realizará mediante una API REST.

Se utilizará:

- HTTPS para la comunicación.
- JSON para el intercambio de información.
- REST para la comunicación entre componentes.

## 2.5 Restricciones principales

Las principales restricciones consideradas son:

- La aplicación debe utilizar una arquitectura monolítica.
- La información debe almacenarse en una base de datos PostgreSQL.
- El backend debe desarrollarse utilizando Java y Spring Boot.
- La interfaz web debe desarrollarse utilizando React.
- La comunicación entre frontend y backend debe realizarse mediante una API REST.
- El sistema debe permitir la integración entre los diferentes módulos del ERP.