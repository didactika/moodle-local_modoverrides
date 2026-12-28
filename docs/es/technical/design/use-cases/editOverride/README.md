---
id: UC-003
name: editOverride
title: Cambiar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Cambiar una excepción — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editOverride/README.md) | [Análisis](../../../analysis/use-cases/editOverride/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/editOverride/README.md) | [Pruebas](../../../implementation/use-cases/editOverride/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/editOverride/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:62` |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` |
| `override_manager::can_view_override` | método | `classes/local/override_manager.php:587` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `overrideedit.php` | `id` | redirección a la lista | `invalidoverrideid`; errores de validación |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides` | actualización |
| `local_modoverrides_date` | borrado y creación |
| `role_assignments`, `event` | creación o borrado |
