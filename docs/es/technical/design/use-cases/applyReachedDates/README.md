---
id: UC-012
name: applyReachedDates
title: Aplicar las fechas que se alcanzan
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Aplicar las fechas que se alcanzan — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/applyReachedDates/README.md) | [Análisis](../../../analysis/use-cases/applyReachedDates/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/applyReachedDates/README.md) | [Pruebas](../../../implementation/use-cases/applyReachedDates/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/applyReachedDates/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `sync_overrides::execute` | método | `classes/task/sync_overrides.php:46` |
| `sync_overrides::get_cmids_to_sync` | método | `classes/task/sync_overrides.php:68` |
| `access_sync::sync_cm` | método | `classes/local/access_sync.php:48` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides\task\sync_overrides` | `lastsynctime` | roles, `lastsynctime` | el periodo se repite |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides*`, `forum`, `workshop` | lectura |
| `role_assignments` | creación o borrado |
| `config_plugins` | actualización |
