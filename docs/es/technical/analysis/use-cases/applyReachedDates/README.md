---
id: UC-012
name: applyReachedDates
title: Aplicar las fechas que se alcanzan
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Aplicar las fechas que se alcanzan — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/applyReachedDates/README.md) | **Análisis** | [Diseño](../../../design/use-cases/applyReachedDates/README.md) | [Implementación](../../../implementation/use-cases/applyReachedDates/README.md) | [Pruebas](../../../implementation/use-cases/applyReachedDates/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/applyReachedDates/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | Por donde Moodle o el cron lo inicia. |
| ApplyReachedDatesController | control | Elige las actividades a sincronizar. |
| ExtensionController | control | Da o quita el rol. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |
| Activity | entidad | Un foro, taller, cuestionario, tarea o lección con sus fechas. |
| Extension | entidad | El rol que deja a un usuario actuar fuera de las fechas de la actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | El control guarda la hora solo al final. |

## Colaboración

![Colaboración](./collaboration.svg)
