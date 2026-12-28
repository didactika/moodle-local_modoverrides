---
id: UC-001
name: openOverrides
title: Ver las excepciones de una actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver las excepciones de una actividad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOverrides/README.md) | [Análisis](../../../analysis/use-cases/openOverrides/README.md) | [Diseño](../../../design/use-cases/openOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `overrides.php` | página | `overrides.php:39` | sí |
| `adapters::require_supported` | método | `classes/local/adapters.php:79` | sí |
| `override_manager::require_read_capability` | método | `classes/local/override_manager.php:574` | sí |
| `override_manager::get_ineffective_dates` | método | `classes/local/override_manager.php:338` | sí |
| `overrides_actions` | salida | `classes/output/overrides_actions.php:35` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Las actividades con excepciones propias van a su página | A1 | `tests/behat/manage_overrides.feature:89` | pasa |
| Las actividades no admitidas dan un error | A1, A2 | `tests/local/adapters_test.php:58` | pasa |
| Un profesor añade, edita y borra una excepción en la lista | flujo principal, pasos 1 y 3 | `tests/behat/manage_overrides.feature:36` | pasa |
| Sin prueba automática | A3, A4 |  | sin ejecutar |
