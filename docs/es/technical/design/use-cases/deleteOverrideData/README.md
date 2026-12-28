---
id: UC-019
name: deleteOverrideData
title: Borrar los datos de excepciones de personas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Borrar los datos de excepciones de personas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverrideData/README.md) | [Análisis](../../../analysis/use-cases/deleteOverrideData/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideData/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteOverrideData/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `provider::delete_data_for_user` | método | `classes/privacy/provider.php:133` |
| `provider::delete_data_for_users` | método | `classes/privacy/provider.php:145` |
| `provider::delete_data_for_all_users_in_context` | método | `classes/privacy/provider.php:115` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `core_privacy` provider | usuarios y contextos | excepciones quitadas | — |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | borrado |
| `role_assignments`, `event` | borrado |
