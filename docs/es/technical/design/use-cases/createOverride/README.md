---
id: UC-002
name: createOverride
title: Añadir una excepción
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Añadir una excepción — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createOverride/README.md) | [Análisis](../../../analysis/use-cases/createOverride/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createOverride/README.md) | [Pruebas](../../../implementation/use-cases/createOverride/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createOverride/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `overrideedit.php` | página | `overrideedit.php:105` |
| `edit_override_form` | formulario | `classes/form/edit_override_form.php:36` |
| `override_manager::validate_data` | método | `classes/local/override_manager.php:214` |
| `override_manager::save_override` | método | `classes/local/override_manager.php:359` |
| `access_sync::sync_user` | método | `classes/local/access_sync.php:58` |
| `calendar::update_events` | método | `classes/local/calendar.php:69` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `overrideedit.php` | `cmid`, `action=adduser|addgroup` | redirección a la lista | falta la capacidad; errores de validación |
| `override_manager::save_override(array)` | usuario o grupo y fechas | id de la excepción | `invalid_parameter_exception` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | creación |
| `role_assignments`, `event` | creación o borrado |
