---
id: UC-011
name: deleteOverrideBatch
title: Borrar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Borrar excepciones desde otro sistema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideBatch/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideBatch/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteOverrideBatch/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OverridesApi | frontera | La API que usa el actor. |
| ActivityController | control | Encuentra cada actividad. |
| OverrideController | control | Encuentra y borra cada excepción. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La API cuenta antes de empezar. |
| A2 | El control deshace. |

## Colaboración

![Colaboración](./collaboration.svg)
