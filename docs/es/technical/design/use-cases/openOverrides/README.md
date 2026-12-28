---
id: UC-001
name: openOverrides
title: Ver las excepciones de una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver las excepciones de una actividad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOverrides/README.md) | [Análisis](../../../analysis/use-cases/openOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openOverrides/README.md) | [Pruebas](../../../implementation/use-cases/openOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `overrides.php` | página | `overrides.php:39` |
| `adapters::require_supported` | método | `classes/local/adapters.php:79` |
| `override_manager::require_read_capability` | método | `classes/local/override_manager.php:574` |
| `override_manager::get_ineffective_dates` | método | `classes/local/override_manager.php:338` |
| `overrides_actions` | salida | `classes/output/overrides_actions.php:35` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `overrides.php` | `cmid`, `mode` (`user`, `group`) | la lista de un modo | falta la capacidad; actividad no admitida |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | lectura |
