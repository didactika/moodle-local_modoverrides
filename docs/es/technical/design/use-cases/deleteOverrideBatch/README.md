---
id: UC-011
name: deleteOverrideBatch
title: Borrar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Borrar excepciones desde otro sistema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideBatch/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteOverrideBatch/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `delete_overrides` | función externa | `classes/external/delete_overrides.php:50` |
| `base::delete` | método | `classes/local/override_handler/base.php:218` |
| `plugin::delete_override` | método | `classes/local/override_handler/plugin.php:97` |
| `quiz::delete_override` | método | `classes/local/override_handler/quiz.php:117` |
| `assign::delete_override` | método | `classes/local/override_handler/assign.php:259` |
| `lesson::delete_override` | método | `classes/local/override_handler/lesson.php:211` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides_delete_overrides` | `overrides[]` (`courseid`, `cmid` | `idnumber`, `userid` | `groupid`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | borrado |
| `event`, `role_assignments` | borrado |
