---
id: UC-012
name: applyReachedDates
title: Aplicar las fechas que se alcanzan
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Aplicar las fechas que se alcanzan — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/applyReachedDates/README.md) | [Análisis](../../../analysis/use-cases/applyReachedDates/README.md) | [Diseño](../../../design/use-cases/applyReachedDates/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/applyReachedDates/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/applyReachedDates/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `sync_overrides::execute` | método | `classes/task/sync_overrides.php:46` | sí |
| `sync_overrides::get_cmids_to_sync` | método | `classes/task/sync_overrides.php:68` | sí |
| `access_sync::sync_cm` | método | `classes/local/access_sync.php:48` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Actividades elegidas para un periodo | paso 1 | `tests/task/sync_overrides_test.php:40` | pasa |
| La tarea amplía al usuario | flujo principal | `tests/task/sync_overrides_test.php:64` | pasa |
| Una fecha límite al ejecutar se trata la vez siguiente | RN-005 | `tests/task/sync_overrides_test.php:91` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
