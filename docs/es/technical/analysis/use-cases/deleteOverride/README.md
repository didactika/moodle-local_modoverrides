---
id: UC-005
name: deleteOverride
title: Borrar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Borrar una excepción — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverride/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteOverride/README.md) | [Implementación](../../../implementation/use-cases/deleteOverride/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverride/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteOverride/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteOverrideView | frontera | La página que usa el actor. |
| OverrideController | control | Borra la excepción y lo anota. |
| ExtensionController | control | Quita el rol que ya no corresponde. |
| CalendarEventController | control | Quita los eventos que ya no corresponden. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `canViewOverride` es falso. |
| A2 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
