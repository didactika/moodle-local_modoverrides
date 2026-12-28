---
id: UC-011
name: deleteOverrideBatch
title: Borrar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Borrar excepciones desde otro sistema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | [Diseño](../../../design/use-cases/deleteOverrideBatch/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteOverrideBatch/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteOverrideBatch/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `delete_overrides` | función externa | `classes/external/delete_overrides.php:50` | sí |
| `base::delete` | método | `classes/local/override_handler/base.php:218` | sí |
| `plugin::delete_override` | método | `classes/local/override_handler/plugin.php:97` | sí |
| `quiz::delete_override` | método | `classes/local/override_handler/quiz.php:111` | sí |
| `assign::delete_override` | método | `classes/local/override_handler/assign.php:239` | sí |
| `lesson::delete_override` | método | `classes/local/override_handler/lesson.php:211` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Borra en cada tipo de actividad | flujo principal | `tests/external/override_functions_test.php:283` | pasa |
| Actualiza y borra una excepción de lección | flujo principal | `tests/external/override_functions_test.php:525` | pasa |
| No se borra una excepción inexistente | A2 | `tests/external/override_functions_test.php:390` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
