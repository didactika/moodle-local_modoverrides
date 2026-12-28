---
id: UC-005
name: deleteOverride
title: Borrar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Borrar una excepción — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverride/README.md) | [Análisis](../../../analysis/use-cases/deleteOverride/README.md) | [Diseño](../../../design/use-cases/deleteOverride/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteOverride/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteOverride/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `overridedelete.php` | página | `overridedelete.php:56` | sí |
| `override_manager::delete_overrides` | método | `classes/local/override_manager.php:451` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un profesor borra una excepción | flujo principal | `tests/behat/manage_overrides.feature:36` | pasa |
| Borrar quita el rol | RN-005 | `tests/local/override_manager_test.php:211` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
