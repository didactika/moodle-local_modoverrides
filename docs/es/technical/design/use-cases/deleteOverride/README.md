---
id: UC-005
name: deleteOverride
title: Borrar una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Borrar una excepción — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOverride/README.md) | [Análisis](../../../analysis/use-cases/deleteOverride/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteOverride/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverride/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteOverride/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `overridedelete.php` | página | `overridedelete.php:56` |
| `override_manager::delete_overrides` | método | `classes/local/override_manager.php:451` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `overridedelete.php` | `id`, `confirm`, `sesskey` | redirección a la lista | `invalidoverrideid` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | borrado |
| `role_assignments`, `event` | borrado |
