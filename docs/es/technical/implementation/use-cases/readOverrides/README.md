---
id: UC-008
name: readOverrides
title: Leer las excepciones de una actividad desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Leer las excepciones de una actividad desde otro sistema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readOverrides/README.md) | [Análisis](../../../analysis/use-cases/readOverrides/README.md) | [Diseño](../../../design/use-cases/readOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/readOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/readOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `get_overrides` | función externa | `classes/external/get_overrides.php:65` | sí |
| `override_function::get_handler` | método | `classes/external/override_function.php:173` | sí |
| `override_handler\base::get` | método | `classes/local/override_handler/base.php:62` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Lee excepciones con ajustes heredados | flujo principal | `tests/external/override_functions_test.php:752` | pasa |
| Capacidades para leer | A4 | `tests/external/override_functions_test.php:792` | pasa |
| Los grupos separados limitan el resultado | RN-009 | `tests/external/override_functions_test.php:861` | pasa |
| Sin prueba automática | A1, A2, A3 |  | sin ejecutar |
