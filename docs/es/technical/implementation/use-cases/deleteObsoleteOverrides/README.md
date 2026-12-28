---
id: UC-014
name: deleteObsoleteOverrides
title: Borrar las excepciones que ya no corresponden
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Borrar las excepciones que ya no corresponden — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteObsoleteOverrides/README.md) | [Análisis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | [Diseño](../../../design/use-cases/deleteObsoleteOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteObsoleteOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `override_manager::delete_for_group` | método | `classes/local/override_manager.php:497` | sí |
| `override_manager::delete_for_user` | método | `classes/local/override_manager.php:527` | sí |
| `override_manager::fire_deleted_events` | método | `classes/local/override_manager.php:554` | sí |
| `observer::course_module_deleted` | método | `classes/observer.php:95` | sí |
| `observer::course_content_deleted` | método | `classes/observer.php:109` | sí |
| `observer::user_deleted` | método | `classes/observer.php:154` | sí |
| `observer::course_reset_ended` | método | `classes/observer.php:139` | sí |
| `hook_callbacks::after_group_deleted` | método | `classes/local/hook_callbacks.php:197` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Grupo borrado | flujo principal | `tests/local/hook_callbacks_test.php:95` | pasa |
| Foro borrado | flujo principal | `tests/local/hook_callbacks_test.php:124` | pasa |
| Curso borrado | flujo principal | `tests/local/hook_callbacks_test.php:170` | pasa |
| Usuario borrado | flujo principal | `tests/local/hook_callbacks_test.php:155` | pasa |
| Reinicio de curso | A1 | `tests/local/calendar_test.php:180` | pasa |
| Eventos de borrado de un grupo | flujo principal | `tests/local/override_manager_test.php:247` | pasa |
| Eventos de borrado de un usuario | flujo principal | `tests/local/override_manager_test.php:276` | pasa |
| Actividad inexistente saltada | A3 | `tests/local/override_manager_test.php:304` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
