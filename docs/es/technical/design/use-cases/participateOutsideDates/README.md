---
id: UC-007
name: participateOutsideDates
title: Publicar o enviar fuera de las fechas de la actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Publicar o enviar fuera de las fechas de la actividad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/participateOutsideDates/README.md) | [Análisis](../../../analysis/use-cases/participateOutsideDates/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/participateOutsideDates/README.md) | [Pruebas](../../../implementation/use-cases/participateOutsideDates/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/participateOutsideDates/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local_modoverrides_after_require_login` | función de retorno | `lib.php:34` |
| `hook_callbacks::after_require_login` | método | `classes/local/hook_callbacks.php:111` |
| `access_sync::check_current_user` | método | `classes/local/access_sync.php:84` |
| `forum::is_extended` | método | `classes/local/adapter/forum.php:128` |
| `workshop::is_extended` | método | `classes/local/adapter/workshop.php:116` |
| `forum::get_request_cm` | método | `classes/local/adapter/forum.php:351` |
| `access_sync::apply` | método | `classes/local/access_sync.php:385` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_modoverrides_after_require_login` | curso y módulo | rol asignado o retirado | capturados y anotados |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `role_assignments` (`component = local_modoverrides`) | creación o borrado |
