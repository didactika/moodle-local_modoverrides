---
id: UC-010
name: updateOverrideBatch
title: Cambiar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Cambiar excepciones desde otro sistema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/updateOverrideBatch/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/updateOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/updateOverrideBatch/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/updateOverrideBatch/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `update_overrides` | función externa | `classes/external/update_overrides.php:52` |
| `base::update` | método | `classes/local/override_handler/base.php:193` |
| `override_function::process` | método | `classes/external/override_function.php:101` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides_update_overrides` | `overrides[]` (con `settings[]`) | `overrides[]` (`cmid`, `modname`, `id`) | `wstoomanyoverrides`, `wsoverrideerror` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | actualización |
| `event`, `role_assignments` | creación o borrado |
