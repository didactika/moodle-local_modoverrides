---
id: UC-014
name: deleteObsoleteOverrides
title: Borrar las excepciones que ya no corresponden
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Borrar las excepciones que ya no corresponden — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteObsoleteOverrides/README.md) | [Implementación](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteObsoleteOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Moodle | frontera | Por donde Moodle o el cron lo inicia. |
| OverrideController | control | Borra lo que depende de lo borrado. |
| ExtensionController | control | Quita los roles que ya no corresponden. |
| CalendarEventController | control | Quita los eventos. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `deleteAll` sin eventos. |
| A2 | La función del gancho lo captura. |
| A3 | OverrideController salta esa actividad y sigue con la siguiente. |

## Colaboración

![Colaboración](./collaboration.svg)
