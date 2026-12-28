---
id: UC-010
name: updateOverrideBatch
title: Cambiar excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Cambiar excepciones desde otro sistema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/updateOverrideBatch/README.md) | [Diseño](../../../design/use-cases/updateOverrideBatch/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/updateOverrideBatch/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/updateOverrideBatch/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `update_overrides` | función externa | `classes/external/update_overrides.php:52` | sí |
| `base::update` | método | `classes/local/override_handler/base.php:193` | sí |
| `override_function::process` | método | `classes/external/override_function.php:101` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Conserva los demás ajustes | flujo principal, RN-011 | `tests/external/override_functions_test.php:227` | pasa |
| El valor de la actividad deja de cambiarlo | RN-011 | `tests/external/override_functions_test.php:265` | pasa |
| `inherit` deja de cambiarlo | RN-011 | `tests/external/override_functions_test.php:718` | pasa |
| No se actualiza una excepción inexistente | A2 | `tests/external/override_functions_test.php:390` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
