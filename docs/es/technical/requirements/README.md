---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

19 casos de uso, 6 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Ver las excepciones de una actividad](./use-cases/openOverrides/README.md) | [Profesor](./context-teacher.svg) | Excepciones | RF-001 | [ficha](../analysis/use-cases/openOverrides/README.md) | [ficha](../design/use-cases/openOverrides/README.md) | [ficha](../implementation/use-cases/openOverrides/README.md) | borrador |
| UC-002 | [Añadir una excepción](./use-cases/createOverride/README.md) | [Profesor](./context-teacher.svg) | Excepciones | RF-002 | [ficha](../analysis/use-cases/createOverride/README.md) | [ficha](../design/use-cases/createOverride/README.md) | [ficha](../implementation/use-cases/createOverride/README.md) | borrador |
| UC-003 | [Cambiar una excepción](./use-cases/editOverride/README.md) | [Profesor](./context-teacher.svg) | Excepciones | RF-003 | [ficha](../analysis/use-cases/editOverride/README.md) | [ficha](../design/use-cases/editOverride/README.md) | [ficha](../implementation/use-cases/editOverride/README.md) | borrador |
| UC-004 | [Copiar una excepción a otro](./use-cases/duplicateOverride/README.md) | [Profesor](./context-teacher.svg) | Excepciones | RF-004 | [ficha](../analysis/use-cases/duplicateOverride/README.md) | [ficha](../design/use-cases/duplicateOverride/README.md) | [ficha](../implementation/use-cases/duplicateOverride/README.md) | borrador |
| UC-005 | [Borrar una excepción](./use-cases/deleteOverride/README.md) | [Profesor](./context-teacher.svg) | Excepciones | RF-005 | [ficha](../analysis/use-cases/deleteOverride/README.md) | [ficha](../design/use-cases/deleteOverride/README.md) | [ficha](../implementation/use-cases/deleteOverride/README.md) | borrador |
| UC-006 | [Ver mis fechas](./use-cases/openOwnDates/README.md) | [Estudiante](./context-student.svg) | Fechas del estudiante | RF-006 | [ficha](../analysis/use-cases/openOwnDates/README.md) | [ficha](../design/use-cases/openOwnDates/README.md) | [ficha](../implementation/use-cases/openOwnDates/README.md) | borrador |
| UC-007 | [Publicar o enviar fuera de las fechas de la actividad](./use-cases/participateOutsideDates/README.md) | [Estudiante](./context-student.svg) | Fechas del estudiante | RF-007 | [ficha](../analysis/use-cases/participateOutsideDates/README.md) | [ficha](../design/use-cases/participateOutsideDates/README.md) | [ficha](../implementation/use-cases/participateOutsideDates/README.md) | borrador |
| UC-008 | [Leer las excepciones de una actividad desde otro sistema](./use-cases/readOverrides/README.md) | [Integración](./context-integration.svg) | Servicios web | RF-008 | [ficha](../analysis/use-cases/readOverrides/README.md) | [ficha](../design/use-cases/readOverrides/README.md) | [ficha](../implementation/use-cases/readOverrides/README.md) | borrador |
| UC-009 | [Crear excepciones desde otro sistema](./use-cases/createOverrideBatch/README.md) | [Integración](./context-integration.svg) | Servicios web | RF-009 | [ficha](../analysis/use-cases/createOverrideBatch/README.md) | [ficha](../design/use-cases/createOverrideBatch/README.md) | [ficha](../implementation/use-cases/createOverrideBatch/README.md) | borrador |
| UC-010 | [Cambiar excepciones desde otro sistema](./use-cases/updateOverrideBatch/README.md) | [Integración](./context-integration.svg) | Servicios web | RF-010 | [ficha](../analysis/use-cases/updateOverrideBatch/README.md) | [ficha](../design/use-cases/updateOverrideBatch/README.md) | [ficha](../implementation/use-cases/updateOverrideBatch/README.md) | borrador |
| UC-011 | [Borrar excepciones desde otro sistema](./use-cases/deleteOverrideBatch/README.md) | [Integración](./context-integration.svg) | Servicios web | RF-011 | [ficha](../analysis/use-cases/deleteOverrideBatch/README.md) | [ficha](../design/use-cases/deleteOverrideBatch/README.md) | [ficha](../implementation/use-cases/deleteOverrideBatch/README.md) | borrador |
| UC-012 | [Aplicar las fechas que se alcanzan](./use-cases/applyReachedDates/README.md) | [Planificador](./context-scheduler.svg) | Mantenimiento | RF-012 | [ficha](../analysis/use-cases/applyReachedDates/README.md) | [ficha](../design/use-cases/applyReachedDates/README.md) | [ficha](../implementation/use-cases/applyReachedDates/README.md) | borrador |
| UC-013 | [Volver a aplicar las excepciones tras un cambio](./use-cases/reapplyOverrides/README.md) | [Sistema](./context-system.svg) | Mantenimiento | RF-013 | [ficha](../analysis/use-cases/reapplyOverrides/README.md) | [ficha](../design/use-cases/reapplyOverrides/README.md) | [ficha](../implementation/use-cases/reapplyOverrides/README.md) | borrador |
| UC-014 | [Borrar las excepciones que ya no corresponden](./use-cases/deleteObsoleteOverrides/README.md) | [Sistema](./context-system.svg) | Mantenimiento | RF-014 | [ficha](../analysis/use-cases/deleteObsoleteOverrides/README.md) | [ficha](../design/use-cases/deleteObsoleteOverrides/README.md) | [ficha](../implementation/use-cases/deleteObsoleteOverrides/README.md) | borrador |
| UC-015 | [Reparar los eventos de calendario de las excepciones](./use-cases/repairCalendarEvents/README.md) | [Sistema](./context-system.svg), [Planificador](./context-scheduler.svg) | Mantenimiento | RF-015 | [ficha](../analysis/use-cases/repairCalendarEvents/README.md) | [ficha](../design/use-cases/repairCalendarEvents/README.md) | [ficha](../implementation/use-cases/repairCalendarEvents/README.md) | borrador |
| UC-016 | [Incluir las excepciones de una actividad en una copia](./use-cases/backupOverrides/README.md) | [Profesor](./context-teacher.svg) | Datos del sitio | RF-016 | [ficha](../analysis/use-cases/backupOverrides/README.md) | [ficha](../design/use-cases/backupOverrides/README.md) | [ficha](../implementation/use-cases/backupOverrides/README.md) | borrador |
| UC-017 | [Restaurar una actividad con sus excepciones](./use-cases/restoreOverrides/README.md) | [Profesor](./context-teacher.svg) | Datos del sitio | RF-016 | [ficha](../analysis/use-cases/restoreOverrides/README.md) | [ficha](../design/use-cases/restoreOverrides/README.md) | [ficha](../implementation/use-cases/restoreOverrides/README.md) | borrador |
| UC-018 | [Exportar los datos de excepciones de una persona](./use-cases/exportOverrideData/README.md) | [Administrador](./context-administrator.svg) | Datos del sitio | RF-017 | [ficha](../analysis/use-cases/exportOverrideData/README.md) | [ficha](../design/use-cases/exportOverrideData/README.md) | [ficha](../implementation/use-cases/exportOverrideData/README.md) | borrador |
| UC-019 | [Borrar los datos de excepciones de personas](./use-cases/deleteOverrideData/README.md) | [Administrador](./context-administrator.svg) | Datos del sitio | RF-017 | [ficha](../analysis/use-cases/deleteOverrideData/README.md) | [ficha](../design/use-cases/deleteOverrideData/README.md) | [ficha](../implementation/use-cases/deleteOverrideData/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Integración

![Integración](./use-cases-integration.svg)

#### Planificador

![Planificador](./use-cases-scheduler.svg)

#### Estudiante

![Estudiante](./use-cases-student.svg)

#### Sistema

![Sistema](./use-cases-system.svg)

#### Profesor

![Profesor](./use-cases-teacher.svg)

### Por paquete

#### Excepciones

![Excepciones](./use-cases-package_overrides.svg)

#### Fechas del estudiante

![Fechas del estudiante](./use-cases-package_studentdates.svg)

#### Servicios web

![Servicios web](./use-cases-package_integration.svg)

#### Mantenimiento

![Mantenimiento](./use-cases-package_upkeep.svg)

#### Datos del sitio

![Datos del sitio](./use-cases-package_sitedata.svg)

<!-- use-cases:end -->

## Convenciones

- El diagrama de contexto de un actor muestra las situaciones en que puede estar; cada flecha es un caso de uso.
- La especificación de un caso de uso es una conversación entre el actor y el sistema: la línea gruesa es el flujo principal, la discontinua una alternativa y la punteada el abandono. Los códigos `A1`, `A2`... son los de sus flujos alternativos.
