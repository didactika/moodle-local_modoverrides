---
id: UC-004
name: duplicateOverride
title: Copiar una excepción a otro
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copiar una excepción a otro — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateOverride/README.md) | [Análisis](../../../analysis/use-cases/duplicateOverride/README.md) | [Diseño](../../../design/use-cases/duplicateOverride/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/duplicateOverride/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/duplicateOverride/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:82` | sí |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1, A2, A3 |  | sin ejecutar |
