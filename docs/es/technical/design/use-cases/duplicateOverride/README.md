---
id: UC-004
name: duplicateOverride
title: Copiar una excepción a otro
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copiar una excepción a otro — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateOverride/README.md) | [Análisis](../../../analysis/use-cases/duplicateOverride/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/duplicateOverride/README.md) | [Pruebas](../../../implementation/use-cases/duplicateOverride/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/duplicateOverride/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:82` |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `overrideedit.php` | `id`, `action=duplicate` | una excepción nueva | `invalidoverrideid` sin `id`; errores de validación |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | creación |
