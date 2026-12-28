---
id: UC-009
name: createOverrideBatch
title: Crear excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Crear excepciones desde otro sistema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverrideBatch/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/createOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/createOverrideBatch/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createOverrideBatch/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OverridesApi | frontera | La API que usa el actor. |
| ActivityController | control | Encuentra cada actividad y cómo se guardan sus excepciones. |
| OverrideController | control | Comprueba y guarda cada excepción. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La API cuenta antes de empezar. |
| A2 | El control deshace y vacía las cachés. |

## Colaboración

![Colaboración](./collaboration.svg)
