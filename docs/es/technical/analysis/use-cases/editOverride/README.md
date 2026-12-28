---
id: UC-003
name: editOverride
title: Cambiar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Cambiar una excepción — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editOverride/README.md) | **Análisis** | [Diseño](../../../design/use-cases/editOverride/README.md) | [Implementación](../../../implementation/use-cases/editOverride/README.md) | [Pruebas](../../../implementation/use-cases/editOverride/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/editOverride/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| EditOverrideView | frontera | La página que usa el actor. |
| OverrideController | control | Valida y guarda la excepción. |
| ExtensionController | control | Decide quién tiene ahora el rol. |
| CalendarEventController | control | Cambia solo los eventos distintos. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `canViewOverride` es falso. |
| A2 | `validate_data` devuelve los errores. |
| A3 | La vista no envía nada. |
| A4 | La vista se recarga. |

## Colaboración

![Colaboración](./collaboration.svg)
