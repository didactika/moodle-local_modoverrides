---
id: UC-001
name: openOverrides
title: Ver las excepciones de una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver las excepciones de una actividad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOverrides/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openOverrides/README.md) | [Implementación](../../../implementation/use-cases/openOverrides/README.md) | [Pruebas](../../../implementation/use-cases/openOverrides/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openOverrides/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenOverridesView | frontera | La página que usa el actor. |
| OverrideController | control | Lee y guarda las excepciones tras comprobar quién lo pide. |
| ActivityController | control | Sabe qué actividades admiten excepciones y sus fechas. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `adapters::require_supported()` redirige. |
| A2 | `adapters::require_supported()` lanza `activitynotsupported`. |
| A3 | La vista recibe un botón desactivado. |
| A4 | La consulta se limita a esos grupos (RN-009). |

## Colaboración

![Colaboración](./collaboration.svg)
