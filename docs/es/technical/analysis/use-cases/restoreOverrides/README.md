---
id: UC-017
name: restoreOverrides
title: Restaurar una actividad con sus excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Restaurar una actividad con sus excepciones — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/restoreOverrides/README.md) | [Implementación](../../../implementation/use-cases/restoreOverrides/README.md) | [Pruebas](../../../implementation/use-cases/restoreOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/restoreOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| BackupApi | frontera | La API que usa el actor. |
| OverrideController | control | Crea las excepciones restauradas. |
| ExtensionController | control | Da el rol que corresponde. |
| CalendarEventController | control | Crea los eventos. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | No hay correspondencia del usuario. |
| A2 | No hay correspondencia del grupo. |

## Colaboración

![Colaboración](./collaboration.svg)
