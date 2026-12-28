---
id: UC-015
name: repairCalendarEvents
title: Reparar los eventos de calendario de las excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Reparar los eventos de calendario de las excepciones — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/repairCalendarEvents/README.md) | [Análisis](../../../analysis/use-cases/repairCalendarEvents/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/repairCalendarEvents/README.md) | [Pruebas](../../../implementation/use-cases/repairCalendarEvents/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/repairCalendarEvents/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `observer::calendar_event_changed` | método | `classes/observer.php:64` |
| `repair_events` | tarea puntual | `classes/task/repair_events.php:34` |
| `check_events` | tarea programada | `classes/task/check_events.php:34` |
| `calendar::needs_repair` | método | `classes/local/calendar.php:135` |
| `calendar::update_events` | método | `classes/local/calendar.php:69` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `repair_events` (`cmid`) | id del módulo | eventos reparados | reintentado por el cron |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `event` | creación o borrado |
