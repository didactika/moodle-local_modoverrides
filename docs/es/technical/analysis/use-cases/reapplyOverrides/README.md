---
id: UC-013
name: reapplyOverrides
title: Volver a aplicar las excepciones tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Volver a aplicar las excepciones tras un cambio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reapplyOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/reapplyOverrides/README.md) | [Implementación](../../../implementation/use-cases/reapplyOverrides/README.md) | [Pruebas](../../../implementation/use-cases/reapplyOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/reapplyOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Moodle | frontera | Por donde Moodle o el cron lo inicia. |
| ReapplyOverridesController | control | Recibe el cambio y busca a qué afecta. |
| ExtensionController | control | Da o quita el rol. |
| CalendarEventController | control | Repara los eventos de una actividad actualizada. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `updateEvents` con reparación. |
| A2 | La función del gancho lo captura. |

## Colaboración

![Colaboración](./collaboration.svg)
