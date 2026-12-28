---
id: UC-002
name: createOverride
title: Añadir una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Añadir una excepción — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverride/README.md) | [Análisis](../../../analysis/use-cases/createOverride/README.md) | [Diseño](../../../design/use-cases/createOverride/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createOverride/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createOverride/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:105` | sí |
| `edit_override_form` | formulario | `classes/form/edit_override_form.php:36` | sí |
| `override_manager::validate_data` | método | `classes/local/override_manager.php:214` | sí |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` | sí |
| `access_sync::sync_user` | método | `classes/local/access_sync.php:58` | sí |
| `calendar::update_events` | método | `classes/local/calendar.php:69` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un profesor añade, edita y borra una excepción | flujo principal | `tests/behat/manage_overrides.feature:36` | pasa |
| El formulario valida las fechas como el foro | A2 | `tests/behat/manage_overrides.feature:59` | pasa |
| Una excepción de grupo en un taller, con el aviso de las fases | flujo principal, RN-007 | `tests/behat/manage_overrides.feature:74` | pasa |
| Errores de validación de los datos | A2, RN-001, RN-002 | `tests/local/override_manager_test.php:101` | pasa |
| Se rechaza una segunda excepción del mismo usuario | RN-001 | `tests/local/override_manager_test.php:121` | pasa |
| Una excepción de usuario da el rol | RN-005 | `tests/local/override_manager_test.php:174` | pasa |
| Sin prueba automática | A1, A3, A4, A5, A6 |  | sin ejecutar |
