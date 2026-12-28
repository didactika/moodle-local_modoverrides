---
id: UC-007
name: participateOutsideDates
title: Publicar o enviar fuera de las fechas de la actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Publicar o enviar fuera de las fechas de la actividad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/participateOutsideDates/README.md) | **Análisis** | [Diseño](../../../design/use-cases/participateOutsideDates/README.md) | [Implementación](../../../implementation/use-cases/participateOutsideDates/README.md) | [Pruebas](../../../implementation/use-cases/participateOutsideDates/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/participateOutsideDates/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ParticipateOutsideDatesView | frontera | La página que usa el actor. |
| ActivityController | control | Encuentra la actividad de la petición y sus fechas. |
| ExtensionController | control | Da o quita el rol. |
| DateWindowController | control | Calcula las fechas del usuario. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `grantOrRevoke` lo retira. |
| A2 | `applies` es falso (RN-006). |
| A3 | `is_extended` es falso. |
| A4 | `ActivityController` encuentra la actividad. |
| A5 | El error se captura (RN-012). |

## Colaboración

![Colaboración](./collaboration.svg)
