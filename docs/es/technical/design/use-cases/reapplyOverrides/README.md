---
id: UC-013
name: reapplyOverrides
title: Volver a aplicar las excepciones tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Volver a aplicar las excepciones tras un cambio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reapplyOverrides/README.md) | [Análisis](../../../analysis/use-cases/reapplyOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/reapplyOverrides/README.md) | [Pruebas](../../../implementation/use-cases/reapplyOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/reapplyOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `hook_callbacks::after_group_membership_added` | método | `classes/local/hook_callbacks.php:179` |
| `hook_callbacks::after_group_membership_removed` | método | `classes/local/hook_callbacks.php:188` |
| `observer::course_module_updated` | método | `classes/observer.php:47` |
| `observer::workshop_phase_switched` | método | `classes/observer.php:86` |
| `observer::user_enrolment_created` | método | `classes/observer.php:123` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `core_group\hook\after_group_membership_*` | grupo y usuarios | roles | capturados y anotados |
| `db/events.php` | evento | roles | los trata Moodle |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `role_assignments` | creación o borrado |
| `event` | creación o borrado |
