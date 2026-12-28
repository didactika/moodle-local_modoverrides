---
id: UC-006
name: openOwnDates
title: Ver mis fechas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver mis fechas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOwnDates/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openOwnDates/README.md) | [Implementación](../../../implementation/use-cases/openOwnDates/README.md) | [Pruebas](../../../implementation/use-cases/openOwnDates/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openOwnDates/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenOwnDatesView | frontera | La página que usa el actor. |
| DateWindowController | control | Calcula las fechas de un usuario a partir de la actividad y las excepciones. |
| CalendarEventController | control | Guarda los eventos; Moodle elige el de mejor prioridad. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `getDates` no devuelve nada. |
| A2 | La vista añade el aviso `postingopens`. |
| A3 | La vista sustituye el aviso del foro. |
| A4 | `hook_callbacks` captura el error (RN-012). |

## Colaboración

![Colaboración](./collaboration.svg)
