---
id: UC-008
name: readOverrides
title: Leer las excepciones de una actividad desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Leer las excepciones de una actividad desde otro sistema — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/readOverrides/README.md) | [Implementación](../../../implementation/use-cases/readOverrides/README.md) | [Pruebas](../../../implementation/use-cases/readOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/readOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OverridesApi | frontera | La API que usa el actor. |
| ActivityController | control | Encuentra la actividad y sus valores. |
| OverrideController | control | Lee las excepciones a las que accede el usuario. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La API rechaza los parámetros. |
| A2 | `findActivity` falla. |
| A3 | No hay manejador para la actividad. |
| A4 | El control comprueba la capacidad. |

## Colaboración

![Colaboración](./collaboration.svg)
