---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Análisis

## Clases de análisis

Cada caso de uso tiene una frontera. Cada concepto principal tiene un control, que es el único que lo cambia. Una frontera habla con controles, nunca con los conceptos.

![Clases de análisis](./class-diagram.svg)

### Excepciones

![Clases de análisis de Excepciones](./class-diagram-overrides.svg)

### Fechas del estudiante

![Clases de análisis de Fechas del estudiante](./class-diagram-studentdates.svg)

### Servicios web

![Clases de análisis de Servicios web](./class-diagram-integration.svg)

### Mantenimiento

![Clases de análisis de Mantenimiento](./class-diagram-upkeep.svg)

### Datos del sitio

![Clases de análisis de Datos del sitio](./class-diagram-sitedata.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Colaboración |
| --- | --- | --- |
| UC-001 | [Ver las excepciones de una actividad](./use-cases/openOverrides/README.md) | [colaboración](./use-cases/openOverrides/collaboration.svg) |
| UC-002 | [Añadir una excepción](./use-cases/createOverride/README.md) | [colaboración](./use-cases/createOverride/collaboration.svg) |
| UC-003 | [Cambiar una excepción](./use-cases/editOverride/README.md) | [colaboración](./use-cases/editOverride/collaboration.svg) |
| UC-004 | [Copiar una excepción a otro](./use-cases/duplicateOverride/README.md) | [colaboración](./use-cases/duplicateOverride/collaboration.svg) |
| UC-005 | [Borrar una excepción](./use-cases/deleteOverride/README.md) | [colaboración](./use-cases/deleteOverride/collaboration.svg) |
| UC-006 | [Ver mis fechas](./use-cases/openOwnDates/README.md) | [colaboración](./use-cases/openOwnDates/collaboration.svg) |
| UC-007 | [Publicar o enviar fuera de las fechas de la actividad](./use-cases/participateOutsideDates/README.md) | [colaboración](./use-cases/participateOutsideDates/collaboration.svg) |
| UC-008 | [Leer las excepciones de una actividad desde otro sistema](./use-cases/readOverrides/README.md) | [colaboración](./use-cases/readOverrides/collaboration.svg) |
| UC-009 | [Crear excepciones desde otro sistema](./use-cases/createOverrideBatch/README.md) | [colaboración](./use-cases/createOverrideBatch/collaboration.svg) |
| UC-010 | [Cambiar excepciones desde otro sistema](./use-cases/updateOverrideBatch/README.md) | [colaboración](./use-cases/updateOverrideBatch/collaboration.svg) |
| UC-011 | [Borrar excepciones desde otro sistema](./use-cases/deleteOverrideBatch/README.md) | [colaboración](./use-cases/deleteOverrideBatch/collaboration.svg) |
| UC-012 | [Aplicar las fechas que se alcanzan](./use-cases/applyReachedDates/README.md) | [colaboración](./use-cases/applyReachedDates/collaboration.svg) |
| UC-013 | [Volver a aplicar las excepciones tras un cambio](./use-cases/reapplyOverrides/README.md) | [colaboración](./use-cases/reapplyOverrides/collaboration.svg) |
| UC-014 | [Borrar las excepciones que ya no corresponden](./use-cases/deleteObsoleteOverrides/README.md) | [colaboración](./use-cases/deleteObsoleteOverrides/collaboration.svg) |
| UC-015 | [Reparar los eventos de calendario de las excepciones](./use-cases/repairCalendarEvents/README.md) | [colaboración](./use-cases/repairCalendarEvents/collaboration.svg) |
| UC-016 | [Incluir las excepciones de una actividad en una copia](./use-cases/backupOverrides/README.md) | [colaboración](./use-cases/backupOverrides/collaboration.svg) |
| UC-017 | [Restaurar una actividad con sus excepciones](./use-cases/restoreOverrides/README.md) | [colaboración](./use-cases/restoreOverrides/collaboration.svg) |
| UC-018 | [Exportar los datos de excepciones de una persona](./use-cases/exportOverrideData/README.md) | [colaboración](./use-cases/exportOverrideData/collaboration.svg) |
| UC-019 | [Borrar los datos de excepciones de personas](./use-cases/deleteOverrideData/README.md) | [colaboración](./use-cases/deleteOverrideData/collaboration.svg) |
