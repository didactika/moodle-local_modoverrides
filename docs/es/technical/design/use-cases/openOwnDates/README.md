---
id: UC-006
name: openOwnDates
title: Ver mis fechas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver mis fechas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOwnDates/README.md) | [Análisis](../../../analysis/use-cases/openOwnDates/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openOwnDates/README.md) | [Pruebas](../../../implementation/use-cases/openOwnDates/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openOwnDates/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `hook_callbacks::before_http_headers` | método | `classes/local/hook_callbacks.php:43` |
| `access_sync::get_windows_in_course` | método | `classes/local/access_sync.php:118` |
| `window::resolve` | método | `classes/local/window.php:45` |
| `forum::show_dates_on_page` | método | `classes/local/adapter/forum.php:191` |
| `forum::show_dates_in_course` | método | `classes/local/adapter/forum.php:297` |
| `workshop::show_dates_on_page` | método | `classes/local/adapter/workshop.php:198` |
| `hide_notice.init` | AMD | `amd/src/hide_notice.js:51` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `core\hook\output\before_http_headers` | tipo de página y módulo | fechas en la página | capturados y anotados |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | lectura |
| `event` | lectura por Moodle |
