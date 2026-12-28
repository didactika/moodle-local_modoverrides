---
id: UC-014
name: deleteObsoleteOverrides
title: Borrar las excepciones que ya no corresponden
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Borrar las excepciones que ya no corresponden — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | [Análisis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteObsoleteOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `override_manager::delete_for_group` | método | `classes/local/override_manager.php:497` |
| `override_manager::delete_for_user` | método | `classes/local/override_manager.php:527` |
| `override_manager::fire_deleted_events` | método | `classes/local/override_manager.php:554` |
| `observer::course_module_deleted` | método | `classes/observer.php:95` |
| `observer::course_content_deleted` | método | `classes/observer.php:109` |
| `observer::user_deleted` | método | `classes/observer.php:154` |
| `observer::course_reset_ended` | método | `classes/observer.php:139` |
| `hook_callbacks::after_group_deleted` | método | `classes/local/hook_callbacks.php:197` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `db/events.php`, `db/hooks.php` | lo borrado | excepciones quitadas; eventos de borrado de las de un grupo o un usuario | errores de grupo capturados; errores al registrar una actividad anotados |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | borrado |
| `event`, `role_assignments` | borrado |
