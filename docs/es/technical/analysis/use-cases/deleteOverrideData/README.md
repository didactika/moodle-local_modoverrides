---
id: UC-019
name: deleteOverrideData
title: Borrar los datos de excepciones de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Borrar los datos de excepciones de personas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideData/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteOverrideData/README.md) | [Implementación](../../../implementation/use-cases/deleteOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideData/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteOverrideData/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| PrivacyApi | frontera | La API que usa el actor. |
| OverrideController | control | Borra las excepciones de usuario. |
| ExtensionController | control | Quita los roles que ya no corresponden. |
| CalendarEventController | control | Quita sus eventos. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |
| CalendarEvent | entidad | Un evento de una fecha de excepción. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La consulta toma a todos. |
| A2 | La consulta toma la lista. |

## Colaboración

![Colaboración](./collaboration.svg)
