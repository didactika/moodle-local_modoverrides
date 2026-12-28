---
id: UC-009
name: createOverrideBatch
title: Crear excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Crear excepciones desde otro sistema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/createOverrideBatch/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/createOverrideBatch/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createOverrideBatch/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `create_overrides` | función externa | `classes/external/create_overrides.php:50` |
| `override_function::process` | método | `classes/external/override_function.php:101` |
| `base::create` | método | `classes/local/override_handler/base.php:175` |
| `plugin::save` | método | `classes/local/override_handler/plugin.php:69` |
| `quiz::save` | método | `classes/local/override_handler/quiz.php:75` |
| `assign::save` | método | `classes/local/override_handler/assign.php:103` |
| `lesson::save` | método | `classes/local/override_handler/lesson.php:92` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides_create_overrides` | `overrides[]` (`courseid`, `cmid` | `idnumber`, `userid` | `groupid`, `settings[]`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | creación |
| `event`, `role_assignments` | creación |
