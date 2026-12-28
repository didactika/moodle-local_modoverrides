---
id: UC-008
name: readOverrides
title: Leer las excepciones de una actividad desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Leer las excepciones de una actividad desde otro sistema — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readOverrides/README.md) | [Análisis](../../../analysis/use-cases/readOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/readOverrides/README.md) | [Pruebas](../../../implementation/use-cases/readOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/readOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `get_overrides` | función externa | `classes/external/get_overrides.php:65` |
| `override_function::get_handler` | método | `classes/external/override_function.php:173` |
| `override_handler\base::get` | método | `classes/local/override_handler/base.php:62` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides_get_overrides` | `courseid`, `cmid` | `idnumber`, `userid`, `groupid` | `overrides[]` (`cmid`, `modname`, `id`, `userid`, `groupid`, `settings[]`) | parámetros, módulo, permiso |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides*`, `quiz_overrides`, `assign_overrides`, `lesson_overrides` | lectura |
