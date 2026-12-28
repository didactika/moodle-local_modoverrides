---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Profesor | Primario | Quien lleva la actividad. Ve sus excepciones con `local/modoverrides:viewoverrides` y las cambia con `local/modoverrides:manageoverrides`. | [UC-001](./use-cases/openOverrides/README.md), [UC-002](./use-cases/createOverride/README.md), [UC-003](./use-cases/editOverride/README.md), [UC-004](./use-cases/duplicateOverride/README.md), [UC-005](./use-cases/deleteOverride/README.md), [UC-016](./use-cases/backupOverrides/README.md), [UC-017](./use-cases/restoreOverrides/README.md) |
| Estudiante | Primario | Participante con una excepción propia o de uno de sus grupos. Quiere ver sus fechas y actuar dentro de ellas. | [UC-006](./use-cases/openOwnDates/README.md), [UC-007](./use-cases/participateOutsideDates/README.md) |
| Integración | Sistema | Otro sistema que lee y escribe excepciones por los servicios web, con un usuario que tiene las capacidades de cada actividad. | [UC-008](./use-cases/readOverrides/README.md), [UC-009](./use-cases/createOverrideBatch/README.md), [UC-010](./use-cases/updateOverrideBatch/README.md), [UC-011](./use-cases/deleteOverrideBatch/README.md) |
| Administrador | Secundario | Atiende las solicitudes de privacidad del sitio. | [UC-018](./use-cases/exportOverrideData/README.md), [UC-019](./use-cases/deleteOverrideData/README.md) |
| Sistema | Sistema | El propio Moodle, cuando anuncia un cambio mediante ganchos y eventos. | [UC-013](./use-cases/reapplyOverrides/README.md), [UC-014](./use-cases/deleteObsoleteOverrides/README.md), [UC-015](./use-cases/repairCalendarEvents/README.md) |
| Planificador | Sistema | El cron de Moodle, que ejecuta las tareas programadas. | [UC-012](./use-cases/applyReachedDates/README.md), [UC-015](./use-cases/repairCalendarEvents/README.md) |

Lo que permite cada capacidad está en [Permisos](page:reference/permissions).
