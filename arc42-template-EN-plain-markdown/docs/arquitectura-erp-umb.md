# Documentación de Arquitectura ERP UMB

> Versión 1.0 | Estado: preliminar | Documento base de arquitectura del sistema ERP UMB

## 1. Introducción y objetivos

La presente documentación describe la arquitectura inicial del sistema ERP UMB, desarrollada bajo la estructura de la plantilla arc42. El objetivo es definir una base sólida para la gestión de procesos empresariales, con enfoque inicial en el módulo de Compras.

### 1.1 Resumen del proyecto

El proyecto ERP UMB busca centralizar y facilitar la gestión de los principales procesos empresariales de la organización. Para el primer sprint se define como alcance inicial el módulo de Compras, con prioridad en la gestión de proveedores y productos.

### 1.2 Requisitos principales

Se trabajará con las siguientes historias de usuario como punto de partida:

- HU-01: Como administrador de compras, quiero registrar un nuevo producto para gestionarlo en futuras órdenes de compra.
- HU-02: Como administrador de compras, quiero registrar un nuevo proveedor con su información de contacto para asociarlo a productos y órdenes.
- HU-03: Como administrador de compras, quiero visualizar la lista de proveedores registrados para seleccionarlos fácilmente.

La selección final de historias quedará condicionada al backlog del producto y a la planificación del sprint.

### 1.3 Objetivos de calidad

Los objetivos de calidad para este proyecto son:

- Mantener el código organizado y fácil de mantener.
- Separar responsabilidades por capas y módulos.
- Validar y comprobar las funcionalidades mediante pruebas.
- Diseñar interfaces simples y claras para el usuario.
- Aplicar principios SOLID.
- Mantener la documentación técnica actualizada.
- Usar control de versiones para registrar cambios.

### 1.4 Stakeholders

El proyecto será desarrollado de forma individual. Por ello, una misma persona asumirá varias responsabilidades.

| Rol | Responsable | Responsabilidad |
| --- | ------------| ----------------|
| Responsable del proyecto | Evelyn Mendoza | Definir alcance, seguimiento y coordinación general. |
| Scrum Master | Evelyn Mendoza | Organizar, priorizar y supervisar el trabajo. |
| Líder técnico | Evelyn Mendoza | Tomar decisiones técnicas y documentarlas. |
| Desarrollo | Evelyn Mendoza | Implementar funcionalidades del sistema. |
| Diseño UI/UX | Evelyn Mendoza | Diseñar interfaces y experiencias de usuario. |
| Documentación | Evelyn Mendoza | Mantener actualizada la documentación arc42. |
| Pruebas | Evelyn Mendoza | Verificar calidad y funcionamiento. |

Los usuarios principales del sistema serán el administrador de compras y los usuarios finales que interactúen con el ERP.

---

## 2. Restricciones de arquitectura

Las principales restricciones definidas para el proyecto son:

- El trabajo se gestionará con Jira o Notion.
- El código se almacenará en un repositorio privado de GitHub.
- Se utilizarán las ramas main, develop y feature.
- Las funcionalidades se desarrollarán en ramas independientes.
- Los cambios se integrarán a develop mediante pull request.
- La documentación de arquitectura seguirán la estructura arc42.
- El diseño de interfaces se realizará en Figma.
- Se aplicarán los principios SOLID.
- La documentación se actualizará durante el desarrollo y no solo al final.
- Las tecnologías definitivas se registrarán cuando se tomen las decisiones correspondientes.

---

## 3. Alcance y contexto

### 3.1 Contexto de negocio

El ERP UMB busca centralizar y facilitar la gestión de diferentes procesos empresariales. El alcance inicial del primer sprint se concentra en el módulo de Compras, con soporte para:

- Registro de productos.
- Registro de proveedores.
- Consulta de proveedores.

El sistema será usado por los usuarios definidos dentro del proyecto, especialmente por el administrador responsable de compras.

Diagrama general del flujo:

```text
Usuario
   |
   v
ERP UMB
   |
   +----> Gestión de Productos
   |
   +----> Gestión de Proveedores
                 |
                 v
          Consulta de proveedores
```

Las demás funcionalidades permanecerán pendientes en el backlog del producto hasta que sean priorizadas.

### 3.2 Contexto técnico

A nivel general, el sistema contará con una interfaz para el usuario, una capa de procesamiento y una capa de almacenamiento de datos.

```text
Usuario
   |
   v
Interfaz de usuario
   |
   v
Backend / API
   |
   v
Base de datos
```

La comunicación entre frontend y backend se plantea mediante una API. Los detalles concretos del stack tecnológico se definirán en una etapa posterior.

---

## 4. Estrategia de solución

La solución se organizará separando la presentación, la lógica de negocio y el acceso a datos.

Las decisiones iniciales son:

- Mantener responsabilidades separadas por capas.
- Utilizar una estructura modular.
- Aplicar principios SOLID.
- Usar una API para la comunicación entre componentes.
- Gestionar el código mediante GitHub.
- Trabajar con ramas feature.
- Revisar los cambios antes de integrarlos a develop.
- Mantener la documentación actualizada.
- Diseñar interfaces en Figma antes de implementarlas.
- Incluir pruebas durante el desarrollo de cada historia.

---

## 5. Vista de bloques

### 5.1 Vista general del sistema

La división inicial propuesta es la siguiente:

```text
ERP UMB
├── Frontend
├── Backend / API
├── Persistencia
└── Base de datos
```

Esta estructura permite desarrollar cada parte de forma independiente y facilita el mantenimiento.

#### Frontend

Se encarga de mostrar las pantallas y recibir la información ingresada por el usuario.

#### Backend / API

Procesa las solicitudes, valida los datos y ejecuta la lógica de negocio.

#### Persistencia

Gestiona las operaciones de almacenamiento y acceso a la información.

#### Base de datos

Almacena la información necesaria para el funcionamiento del ERP.

### 5.2 Nivel 2

```text
Frontend
├── Productos
│   └── Registro de producto
└── Proveedores
    ├── Registro de proveedor
    └── Listado de proveedores
```

```text
Backend
├── Controllers
├── Services
├── Repositories
├── Models / Entities
└── Validaciones
```

#### Módulo de proveedores

```text
Proveedores
├── Controller
├── Service
├── Repository
└── Entity
```

### 5.3 Nivel 3

#### ProveedorController

Recibe las solicitudes relacionadas con proveedores.

Endpoints iniciales:

- POST /api/proveedores
- GET /api/proveedores

#### ProveedorService

Contiene la lógica de negocio y las validaciones relacionadas con proveedores.

#### ProveedorRepository

Gestiona el acceso a la información almacenada de proveedores.

#### ProveedorEntity

Representa la estructura de datos de un proveedor dentro del sistema.

---

## 6. Vista de ejecución

### 6.1 Registro de proveedor

El flujo para registrar un proveedor es el siguiente:

```text
Usuario
   |
   v
Formulario de proveedor
   |
   v
Frontend
   |
   v
POST /api/proveedores
   |
   v
Controller
   |
   v
Service
   |
   v
Repository
   |
   v
Base de datos
   |
   v
Respuesta
   |
   v
Frontend
   |
   v
Usuario
```

### 6.2 Consulta de proveedores

```text
Usuario
   |
   v
Listado de proveedores
   |
   v
GET /api/proveedores
   |
   v
Controller
   |
   v
Service
   |
   v
Repository
   |
   v
Base de datos
   |
   v
Lista de proveedores
   |
   v
Frontend
```

### 6.3 Registro de producto

```text
Usuario
   |
   v
Formulario de producto
   |
   v
Frontend
   |
   v
API
   |
   v
Servicio de productos
   |
   v
Persistencia
   |
   v
Base de datos
```

---

## 7. Vista de despliegue

### 7.1 Nivel 1

```text
+----------------------+
| Usuario / Navegador   |
+----------+-----------+
           |
           v
+----------------------+
| Frontend             |
+----------+-----------+
           |
           v
+----------------------+
| Backend / API        |
+----------+-----------+
           |
           v
+----------------------+
| Base de datos        |
+----------------------+
```

La infraestructura específica aún está pendiente de definición.

### 7.2 Nivel 2

#### Cliente

El usuario accederá al sistema mediante un navegador.

#### Frontend

Ejecutará la interfaz del ERP.

#### Backend

Procesará las solicitudes y la lógica de negocio.

#### Base de datos

Mantendrá la información persistente.

#### Herramientas de apoyo

- GitHub: control de versiones.
- Jira/Notion: gestión del trabajo.
- Figma: diseño UI/UX.
- Notion/Confluence: documentación.

---

## 8. Conceptos transversales

### 8.1 Separación de responsabilidades

Las responsabilidades se dividirán entre capas para evitar concentrar toda la lógica en un mismo componente.

### 8.2 Principios SOLID

Se aplicarán los principios SOLID para mejorar la claridad, extensibilidad y mantenibilidad del código.

### 8.3 Validación y manejo de errores

Los datos ingresados por el usuario deberán validarse antes de ser procesados. Los errores deberán mostrarse con mensajes claros y comprensibles.

### 8.4 Pruebas

Las funcionalidades deberán probarse antes de considerarse terminadas. Se planean pruebas unitarias y pruebas de integración según corresponda.

### 8.5 Control de versiones

El código se gestionará en GitHub con el siguiente flujo:

```text
main
└── develop
    ├── feature/HU-01-productos
    ├── feature/HU-02-proveedores
    └── feature/HU-03-listado-proveedores
```

### 8.6 Documentación

La documentación se actualizará conforme avance el desarrollo, especialmente si una implementación modifica la arquitectura existente.

---

## 9. Decisiones de arquitectura

### ADR-01 — Repositorio GitHub

- Decisión: usar un repositorio privado en GitHub.
- Motivo: mantener control de versiones y un historial de cambios.

### ADR-02 — Rama develop

- Decisión: utilizar develop como rama de integración.
- Motivo: separar el desarrollo de la rama principal.

### ADR-03 — Ramas feature

- Decisión: crear una rama feature por cada historia de usuario o funcionalidad.
- Ejemplo: feature/HU-02-proveedores
- Motivo: aislar cambios y facilitar la revisión.

### ADR-04 — Pull Requests

- Decisión: integrar cambios mediante pull request.
- Motivo: validar el trabajo antes de mezclarlo a develop.

### ADR-05 — Documentación continua

- Decisión: mantener la documentación arc42 actualizada durante el desarrollo.
- Motivo: evitar que la arquitectura quede desactualizada.

### ADR-06 — Tecnologías

- Estado: pendiente.
- Las tecnologías definitivas de frontend, backend y base de datos se registrarán cuando se seleccionen.

---

## 10. Requisitos de calidad

### 10.1 Visión general

Los atributos de calidad prioritarios son:

- Mantenibilidad.
- Usabilidad.
- Testabilidad.
- Seguridad.
- Escalabilidad.
- Rendimiento.

### 10.2 Escenarios de calidad

#### Mantenibilidad

Si se necesita modificar el registro de proveedores, el cambio debería poder realizarse principalmente dentro del módulo correspondiente sin afectar otras áreas no relacionadas.

#### Testabilidad

Si se agrega una nueva validación, esta debe poder probarse de forma independiente.

#### Usabilidad

Cuando se registre un proveedor, el formulario deberá mostrar los campos necesarios y mensajes claros cuando exista un error.

#### Seguridad

Cuando existan mecanismos de autenticación y autorización, las operaciones deberán estar disponibles solo para usuarios con permisos adecuados.

#### Escalabilidad

Si más adelante se agrega un nuevo módulo, este debe poder incorporarse sin romper la estructura existente.

---

## 11. Riesgos y deudas técnicas

Los riesgos identificados inicialmente son:

- Cambios en los requisitos durante el desarrollo.
- Falta de tiempo para completar desarrollo y documentación.
- Errores durante la integración de cambios.
- Definición tardía de tecnologías y patrones de implementación.

La documentación y la arquitectura deben revisarse continuamente para mitigar estos riesgos.

---

## 12. Glosario

| Término | Definición |
| --- ----| --- -------|
| ERP | Sistema de planificación de recursos empresariales. |
| Backend | Capa encargada de la lógica de negocio y procesamiento. |
| Frontend | Capa encargada de la interfaz y experiencia del usuario. |
| API | Interfaz de programación que permite la comunicación entre componentes. |
| Pull Request | Solicitud para revisar e integrar cambios en un repositorio. |
| Sprint | Período de trabajo definido para entregar un conjunto de funcionalidades. |
| Proveedor | Entidad externa que suministra productos o servicios. |
| Producto | Bien o servicio gestionado por la empresa. |

---

## Cierre

Este documento representa la primera versión de la arquitectura del ERP UMB y sirve como base para la evolución del proyecto durante el desarrollo del sprint inicial. Su objetivo es mantener una visión clara de la solución, sus restricciones, su estructura y sus decisiones de diseño.

La documentación deberá actualizarse de forma continua conforme se definan tecnologías definitivas, nuevos requisitos y cambios de alcance. Este enfoque asegura que la arquitectura permanezca alineada con el desarrollo real del sistema y con los objetivos de calidad establecidos.


   |
   v
Base de Datos
   |
   v
Lista de proveedores
   |
   v
Frontend

Registro de producto {#_runtime_scenario_3}

Usuario
   |
   v
Formulario de producto
   |
   v
Frontend
   |
   v
API
   |
   v
Servicio de productos
   |
   v
Persistencia
   |
   v
Base de Datos

Deployment View {#section-deployment-view}

Infrastructure Level 1 {#_infrastructure_level_1}

La vista inicial de despliegue es:

+----------------------+
| Usuario / Navegador  |
+----------+-----------+
           |
           v
+----------------------+
| Frontend             |
+----------+-----------+
           |
           v
+----------------------+
| Backend / API        |
+----------+-----------+
           |
           v
+----------------------+
| Base de Datos        |
+----------------------+

La infraestructura específica todavía está pendiente de definición.

Infrastructure Level 2 {#_infrastructure_level_2}

Cliente

El usuario accederá al sistema mediante un navegador.

Frontend

Ejecutará la interfaz del ERP.

Backend

Procesará las solicitudes y las reglas de negocio.

Base de Datos

Mantendrá la información persistente.

Herramientas de apoyo

GitHub: control de versiones.

Jira/Notion: gestión del trabajo.

Figma: diseño UI/UX.

Notion/Confluence: documentación.

Cross-cutting Concepts {#section-concepts}

Separation of Responsibilities

Las responsabilidades se dividirán entre las diferentes capas para evitar concentrar toda la lógica en un solo componente.

SOLID

Se aplicarán los principios SOLID buscando que las clases y módulos tengan responsabilidades claras y que el código sea más fácil de mantener.

Validation and Error Handling

Los datos ingresados por el usuario deberán validarse antes de ser procesados. Los errores deberán mostrarse de manera comprensible.

Testing

Las funcionalidades deberán probarse antes de considerarlas terminadas. Se realizarán pruebas unitarias y, cuando corresponda, pruebas de integración.

Version Control

El código se gestionará mediante GitHub utilizando:

main
|
+-- develop
     |
     +-- feature/HU-01-productos
     +-- feature/HU-02-proveedores
     +-- feature/HU-03-listado-proveedores

Documentation

La documentación se actualizará conforme avance el desarrollo, especialmente cuando una implementación implique un cambio en la arquitectura.

Architecture Decisions {#section-design-decisions}

ADR-01 — Repositorio GitHub

Decisión: utilizar un repositorio privado en GitHub.

Motivo: tener control de versiones y mantener un historial de los cambios.

ADR-02 — Rama develop

Decisión: utilizar develop como rama de integración.

Motivo: separar el desarrollo de la rama main.

ADR-03 — Ramas feature

Decisión: utilizar una rama feature para cada Historia de Usuario o funcionalidad.

Ejemplo:

feature/HU-02-proveedores

Motivo: mantener aislados los cambios de cada funcionalidad.

ADR-04 — Pull Requests

Decisión: integrar los cambios mediante Pull Request.

Motivo: realizar una revisión antes de incorporar los cambios a develop.

Como el proyecto es individual, esta revisión será una auto-revisión basada en los criterios de aceptación, las pruebas y la Definition of Done.

ADR-05 — Documentación continua

Decisión: mantener arc42 actualizado durante el desarrollo.

Motivo: evitar que la documentación quede desactualizada.

ADR-06 — Tecnologías

Estado: pendiente.

Las tecnologías definitivas de frontend, backend y base de datos se registrarán cuando sean seleccionadas.

Quality Requirements {#section-quality-scenarios}

Quality Requirements Overview {#_quality_requirements_overview}

Los atributos de calidad prioritarios son:

Mantenibilidad: el código debe ser organizado y fácil de modificar.

Usabilidad: las interfaces deben ser claras para el usuario.

Testabilidad: las funcionalidades deben poder comprobarse mediante pruebas.

Seguridad: se deberá proteger el acceso y la información de acuerdo con el alcance definido.

Escalabilidad: la estructura debe permitir incorporar funcionalidades futuras.

Rendimiento: las operaciones principales deben ejecutarse de manera adecuada.

Quality Scenarios {#_quality_scenarios}

Mantenibilidad

Si se necesita modificar el registro de proveedores, el cambio debería poder realizarse principalmente dentro del módulo correspondiente sin afectar funcionalidades que no estén relacionadas.

Testabilidad

Si se agrega una nueva validación, esta deberá poder probarse de manera independiente.

Usabilidad

Cuando se registre un proveedor, el formulario deberá mostrar los campos necesarios y mensajes claros cuando exista un error.

Seguridad

Cuando existan mecanismos de autenticación y autorización, las operaciones deberán estar disponibles únicamente para los usuarios que tengan los permisos correspondientes.

Escalabilidad

Si posteriormente se agrega un nuevo módulo, este deberá poder incorporarse sin modificar completamente los módulos existentes.

Risks and Technical Debts {#section-technical-risks}

Los principales riesgos identificados inicialmente son:

Cambios en los requisitos.

Falta de tiempo para completar desarrollo y documentación.

Errores durante la integración.

Falta de pruebas suficientes.

Dependencia entre funcionalidades.

Decisiones técnicas que todavía están pendientes.

Para reducir estos riesgos, mantendré actualizado el tablero, dividiré las funcionalidades en tareas pequeñas y registraré las decisiones importantes en arc42.

La deuda técnica que aparezca durante el desarrollo será registrada en esta sección para darle seguimiento.

Glossary {#section-glossary}

ERP: sistema utilizado para integrar y gestionar procesos empresariales.

HU: Historia de Usuario.

Scrum: marco de trabajo utilizado para organizar el desarrollo.

Sprint: periodo de trabajo en el que se desarrollan funcionalidades seleccionadas.

Product Backlog: lista priorizada de funcionalidades pendientes.

Sprint Backlog: funcionalidades seleccionadas para un Sprint.

PR: Pull Request utilizado para revisar e integrar cambios.

API REST: interfaz que permite la comunicación entre componentes mediante solicitudes HTTP.

SOLID: principios utilizados para mejorar la organización y mantenibilidad del código.

arc42: plantilla para documentar la arquitectura de un sistema.

DoD: Definition of Done o definición de terminado.

ADR: registro utilizado para documentar una decisión arquitectónica.

Figma: herramienta utilizada para diseñar interfaces.

GitHub: plataforma utilizada para alojar y gestionar el código.

main: rama destinada a versiones estables.

develop: rama destinada a integrar el desarrollo.

feature: rama utilizada para desarrollar una funcionalidad específica.