---
id: UC-015
name: repairCalendarEvents
title: Reparar los eventos de calendario de las excepciones
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Reparar los eventos de calendario de las excepciones — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/repairCalendarEvents/README.md) | [Análisis](../../../analysis/use-cases/repairCalendarEvents/README.md) | [Diseño](../../../design/use-cases/repairCalendarEvents/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/repairCalendarEvents/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/repairCalendarEvents/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `observer::calendar_event_changed` | método | `classes/observer.php:64` | sí |
| `repair_events` | tarea puntual | `classes/task/repair_events.php:34` | sí |
| `check_events` | tarea programada | `classes/task/check_events.php:34` | sí |
| `calendar::needs_repair` | método | `classes/local/calendar.php:135` | sí |
| `calendar::update_events` | método | `classes/local/calendar.php:69` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El foro refresca sus eventos | flujo principal | `tests/local/calendar_test.php:229` | pasa |
| El taller refresca sus eventos | flujo principal | `tests/local/workshop_overrides_test.php:166` | pasa |
| La comprobación horaria | flujo principal, A1 | `tests/local/calendar_test.php:257` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
