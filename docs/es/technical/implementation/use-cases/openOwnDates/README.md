---
id: UC-006
name: openOwnDates
title: Ver mis fechas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Ver mis fechas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openOwnDates/README.md) | [Análisis](../../../analysis/use-cases/openOwnDates/README.md) | [Diseño](../../../design/use-cases/openOwnDates/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openOwnDates/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openOwnDates/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `hook_callbacks::before_http_headers` | método | `classes/local/hook_callbacks.php:43` | sí |
| `access_sync::get_windows_in_course` | método | `classes/local/access_sync.php:118` | sí |
| `window::resolve` | método | `classes/local/window.php:45` | sí |
| `forum::show_dates_on_page` | método | `classes/local/adapter/forum.php:191` | sí |
| `forum::show_dates_in_course` | método | `classes/local/adapter/forum.php:297` | sí |
| `workshop::show_dates_on_page` | método | `classes/local/adapter/workshop.php:198` | sí |
| `hide_notice.init` | AMD | `amd/src/hide_notice.js:51` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El estudiante ve su entrega en el curso y el calendario | flujo principal, A1 | `tests/behat/student_overrides.feature:41` | pasa |
| Fechas propias en la cabecera | paso 2 | `tests/local/hook_callbacks_test.php:469` | pasa |
| Inicio y entrega propios en el curso | paso 1 | `tests/local/hook_callbacks_test.php:531` | pasa |
| Aviso antes del inicio propio | A2 | `tests/local/hook_callbacks_test.php:329` | pasa |
| Entrega propia en un debate | A3 | `tests/local/hook_callbacks_test.php:440` | pasa |
| La página del curso no cambia roles | RN-005 | `tests/local/hook_callbacks_test.php:374` | pasa |
| Fechas propias de un taller en el curso | paso 1 | `tests/local/workshop_overrides_test.php:259` | pasa |
| Sin prueba automática | A4 |  | sin ejecutar |
