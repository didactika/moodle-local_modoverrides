---
id: UC-019
name: deleteOverrideData
title: Borrar los datos de excepciones de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Borrar los datos de excepciones de personas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideData/README.md) | [Análisis](../../../analysis/use-cases/deleteOverrideData/README.md) | [Diseño](../../../design/use-cases/deleteOverrideData/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteOverrideData/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteOverrideData/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `provider::delete_data_for_user` | método | `classes/privacy/provider.php:133` | sí |
| `provider::delete_data_for_users` | método | `classes/privacy/provider.php:145` | sí |
| `provider::delete_data_for_all_users_in_context` | método | `classes/privacy/provider.php:115` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Borrar los datos de una persona | flujo principal | `tests/privacy/provider_test.php:111` | pasa |
| Borrar los datos de varias personas | A2 | `tests/privacy/provider_test.php:124` | pasa |
| Borrar todo en una actividad | A1 | `tests/privacy/provider_test.php:137` | pasa |
