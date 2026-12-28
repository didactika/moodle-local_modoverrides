---
id: IMP
status: draft
origin: code
sourceOfTruth: code
---

# Implementación

El [mapa del código](./code-map.md) indica dónde está en el código cada concepto del modelo. Cada caso de uso tiene una ficha con su código y sus pruebas.

«A test marked as passing ran with the last automatic checks of the branch. A flow without an automated test is listed as not run.¦Una prueba marcada como «pasa» se ejecutó en las últimas comprobaciones automáticas de la rama. Un flujo sin prueba automática figura como «sin ejecutar».»

## Casos de uso

| ID | Caso de uso | Código y pruebas |
| --- | --- | --- |
| UC-001 | Ver las excepciones de una actividad | [ficha](./use-cases/openOverrides/README.md) |
| UC-002 | Añadir una excepción | [ficha](./use-cases/createOverride/README.md) |
| UC-003 | Cambiar una excepción | [ficha](./use-cases/editOverride/README.md) |
| UC-004 | Copiar una excepción a otro | [ficha](./use-cases/duplicateOverride/README.md) |
| UC-005 | Borrar una excepción | [ficha](./use-cases/deleteOverride/README.md) |
| UC-006 | Ver mis fechas | [ficha](./use-cases/openOwnDates/README.md) |
| UC-007 | Publicar o enviar fuera de las fechas de la actividad | [ficha](./use-cases/participateOutsideDates/README.md) |
| UC-008 | Leer las excepciones de una actividad desde otro sistema | [ficha](./use-cases/readOverrides/README.md) |
| UC-009 | Crear excepciones desde otro sistema | [ficha](./use-cases/createOverrideBatch/README.md) |
| UC-010 | Cambiar excepciones desde otro sistema | [ficha](./use-cases/updateOverrideBatch/README.md) |
| UC-011 | Borrar excepciones desde otro sistema | [ficha](./use-cases/deleteOverrideBatch/README.md) |
| UC-012 | Aplicar las fechas que se alcanzan | [ficha](./use-cases/applyReachedDates/README.md) |
| UC-013 | Volver a aplicar las excepciones tras un cambio | [ficha](./use-cases/reapplyOverrides/README.md) |
| UC-014 | Borrar las excepciones que ya no corresponden | [ficha](./use-cases/deleteObsoleteOverrides/README.md) |
| UC-015 | Reparar los eventos de calendario de las excepciones | [ficha](./use-cases/repairCalendarEvents/README.md) |
| UC-016 | Incluir las excepciones de una actividad en una copia | [ficha](./use-cases/backupOverrides/README.md) |
| UC-017 | Restaurar una actividad con sus excepciones | [ficha](./use-cases/restoreOverrides/README.md) |
| UC-018 | Exportar los datos de excepciones de una persona | [ficha](./use-cases/exportOverrideData/README.md) |
| UC-019 | Borrar los datos de excepciones de personas | [ficha](./use-cases/deleteOverrideData/README.md) |
