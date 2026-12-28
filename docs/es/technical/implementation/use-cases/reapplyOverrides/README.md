---
id: UC-013
name: reapplyOverrides
title: Volver a aplicar las excepciones tras un cambio
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Volver a aplicar las excepciones tras un cambio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reapplyOverrides/README.md) | [Análisis](../../../analysis/use-cases/reapplyOverrides/README.md) | [Diseño](../../../design/use-cases/reapplyOverrides/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/reapplyOverrides/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/reapplyOverrides/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `hook_callbacks::after_group_membership_added` | método | `classes/local/hook_callbacks.php:179` | sí |
| `hook_callbacks::after_group_membership_removed` | método | `classes/local/hook_callbacks.php:188` | sí |
| `observer::course_module_updated` | método | `classes/observer.php:47` | sí |
| `observer::workshop_phase_switched` | método | `classes/observer.php:86` | sí |
| `observer::user_enrolment_created` | método | `classes/observer.php:123` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Cambios de miembros de grupo | flujo principal | `tests/local/hook_callbacks_test.php:84` | pasa |
| Se actualiza el foro | A1 | `tests/local/hook_callbacks_test.php:111` | pasa |
| Baja y nueva matrícula | flujo principal | `tests/local/hook_callbacks_test.php:142` | pasa |
| Cambio de fase del taller | flujo principal | `tests/local/workshop_overrides_test.php:110` | pasa |
| Un fallo no bloquea los cambios de grupo | A2 | `tests/local/hook_callbacks_test.php:292` | pasa |
