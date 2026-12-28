---
id: UC-003
name: editOverride
title: Cambiar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Cambiar una excepción — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editOverride/README.md) | [Análisis](../../../analysis/use-cases/editOverride/README.md) | [Diseño](../../../design/use-cases/editOverride/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/editOverride/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/editOverride/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:62` | sí |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` | sí |
| `override_manager::can_view_override` | método | `classes/local/override_manager.php:630` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un profesor edita la fecha de una excepción | flujo principal | `tests/behat/manage_overrides.feature:36` | pasa |
| Solo se vuelven a crear los eventos que cambian | RN-008 | `tests/local/calendar_test.php:109` | pasa |
| Sin prueba automática | A1, A2, A3, A4 |  | sin ejecutar |
