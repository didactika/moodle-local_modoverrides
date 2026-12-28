---
id: UC-015
name: repairCalendarEvents
title: Reparar los eventos de calendario de las excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Reparar los eventos de calendario de las excepciones — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/repairCalendarEvents/README.md) | **Análisis** | [Diseño](../../../design/use-cases/repairCalendarEvents/README.md) | [Implementación](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Pruebas](../../../implementation/use-cases/repairCalendarEvents/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/repairCalendarEvents/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Moodle | frontera | Por donde Moodle o el cron lo inicia. |
| CalendarEventController | control | Compara y vuelve a crear los eventos. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `needsRepair` es falso. |
| A2 | `is_updating` es cierto. |

## Colaboración

![Colaboración](./collaboration.svg)
