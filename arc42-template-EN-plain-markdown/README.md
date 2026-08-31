git# Taller de Arquitectura de Software - Sistema ERP

## Descripción

Este repositorio contiene el desarrollo del taller de arquitectura de software para el diseño de un sistema ERP (Enterprise Resource Planning).

El proyecto utiliza la documentación basada en la plantilla **arc42** y diferentes diagramas UML desarrollados mediante PlantUML.

## Objetivo

El objetivo del taller es diseñar una arquitectura inicial para un sistema ERP que permita integrar diferentes procesos empresariales.

Los principales módulos considerados son:

- Módulo de Compras.
- Módulo de Facturación.
- Módulo Stock/Costos.
- Módulo de Activos Fijos.
- Módulo de Empleados.
- Módulo EIS.

## Módulo de Compras

Para el desarrollo detallado se seleccionó el Módulo de Compras.

Las principales funcionalidades consideradas son:

- Registro de productos.
- Gestión de proveedores.
- Gestión de órdenes de compra.
- Consulta de productos.
- Asociación entre productos y proveedores.

## Arquitectura

Para el sistema se propone una arquitectura monolítica compuesta por:

- Frontend desarrollado con React.
- API desarrollada con Java y Spring Boot.
- Base de datos PostgreSQL.
- Comunicación mediante API REST y JSON.

## Diagramas

Los diagramas desarrollados para el proyecto son:

### Diagrama de Contexto - C1

Representa el sistema ERP como una caja negra y muestra su interacción con los principales usuarios y sistemas externos.

![Diagrama de Contexto](./docs/images/c1_context.png)

### Diagrama de Contenedores - C2

Representa los principales componentes internos del sistema ERP.

![Diagrama de Contenedores](./docs/images/c2_containers.png)

### Diagrama de Secuencia

Representa el flujo para el escenario de registro de un nuevo producto.

![Diagrama de Secuencia](./docs/images/diagrama_secuencia.png)

### Modelo Entidad-Relación

Representa las principales entidades relacionadas con el proceso de compras.

![Modelo Entidad-Relación](./docs/images/mer_compras.png)

## Documentación arc42

La documentación de arquitectura se encuentra organizada en los siguientes documentos:

- [Introducción y objetivos](./docs/arc42/01_introduction_and_goals.md)
- [Restricciones de arquitectura](./docs/arc42/02_architecture_constraints.md)
- [Contexto del sistema](./docs/arc42/03_system_scope_and_context.md)
- [Vista de bloques de construcción](./docs/arc42/05_building_block_view.md)
- [Vista de ejecución](./docs/arc42/06_runtime_view.md)
- [Vista de despliegue](./docs/arc42/07_deployment_view.md)
- [Glosario](./docs/arc42/10_glossary.md)

## Herramientas utilizadas

- Visual Studio Code.
- PlantUML.
- GitHub.
- Markdown.
- Jira/Notion para la gestión del backlog.

## Estructura del repositorio

```text
arc42-template-EN-plain-markdown/
├── README.md
├── backend/
│   ├── .env.example
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── public/
│   ├── repositories/
│   ├── routes/
│   ├── services/
│   └── README.md
├── frontend/
│   ├── .env.example
│   ├── public/
│   ├── src/
│   ├── index.html
│   ├── package.json
│   ├── vite.config.js
│   └── README.md
├── database/
│   └── database.sql
├── docs/
│   ├── arc42/
│   │   ├── 01_introduction_and_goals.md
│   │   ├── 02_architecture_constraints.md
│   │   ├── 03_system_scope_and_context.md
│   │   ├── 05_building_block_view.md
│   │   ├── 06_runtime_view.md
│   │   ├── 07_deployment_view.md
│   │   ├── 10_glossary.md
│   │   └── arc42-template-EN.md
│   ├── diagrams/
│   │   ├── diagrama_contexto.puml
│   │   ├── diagrama_contenedores.puml
│   │   ├── diagrama_MER.puml
│   │   └── diagrama_secuencia.puml
│   ├── images/
│   │   ├── c1_context.png
│   │   ├── c2_containers.png
│   │   ├── diagrama_secuencia.png
│   │   └── mer_compras.png
│   └── arquitectura-erp-umb.md
├── images/
│   └── arc42-logo.png
├── tests/
│   └── validation_test.php
└── .git/
```