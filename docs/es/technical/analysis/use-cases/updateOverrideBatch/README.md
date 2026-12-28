---
id: UC-010
name: updateOverrideBatch
title: Cambiar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Cambiar excepciones desde otro sistema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateOverrideBatch/README.md) | **Análisis** | [Diseño](../../../design/use-cases/updateOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/updateOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/updateOverrideBatch/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/updateOverrideBatch/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OverridesApi | frontera | La API que usa el actor. |
| ActivityController | control | Encuentra cada actividad. |
| OverrideController | control | Combina, comprueba y guarda. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La API cuenta antes de empezar. |
| A2 | El control deshace. |

## Colaboración

![Colaboración](./collaboration.svg)
