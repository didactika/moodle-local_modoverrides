---
id: UC-009
name: createOverrideBatch
title: Crear excepciones desde otro sistema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Crear excepciones desde otro sistema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverrideBatch/README.md) | [Análisis](../../../analysis/use-cases/createOverrideBatch/README.md) | [Diseño](../../../design/use-cases/createOverrideBatch/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createOverrideBatch/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createOverrideBatch/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `create_overrides` | función externa | `classes/external/create_overrides.php:50` | sí |
| `override_function::process` | método | `classes/external/override_function.php:101` | sí |
| `base::create` | método | `classes/local/override_handler/base.php:175` | sí |
| `plugin::save` | método | `classes/local/override_handler/plugin.php:69` | sí |
| `quiz::save` | método | `classes/local/override_handler/quiz.php:75` | sí |
| `assign::save` | método | `classes/local/override_handler/assign.php:83` | sí |
| `lesson::save` | método | `classes/local/override_handler/lesson.php:92` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Excepción de grupo en un foro por número ID | flujo principal | `tests/external/override_functions_test.php:123` | pasa |
| Excepción de usuario en un cuestionario | flujo principal | `tests/external/override_functions_test.php:148` | pasa |
| Excepción de grupo en una tarea | flujo principal | `tests/external/override_functions_test.php:175` | pasa |
| Excepción de usuario en una lección | flujo principal | `tests/external/override_functions_test.php:453` | pasa |
| Todo o nada | A2 | `tests/external/override_functions_test.php:313` | pasa |
| Se rechazan excepciones no válidas | A2, RN-001 | `tests/external/override_functions_test.php:362` | pasa |
| Se exige la capacidad de cada actividad | A2 | `tests/external/override_functions_test.php:851` | pasa |
| Los grupos separados limitan lo que se escribe | RN-009 | `tests/external/override_functions_test.php:873` | pasa |
| Más de 100 excepciones | A1 | `tests/external/override_functions_test.php:695` | pasa |
