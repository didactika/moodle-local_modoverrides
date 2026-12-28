---
id: UC-007
name: participateOutsideDates
title: Publicar o enviar fuera de las fechas de la actividad
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Publicar o enviar fuera de las fechas de la actividad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/participateOutsideDates/README.md) | [Análisis](../../../analysis/use-cases/participateOutsideDates/README.md) | [Diseño](../../../design/use-cases/participateOutsideDates/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/participateOutsideDates/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/participateOutsideDates/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local_modoverrides_after_require_login` | función de retorno | `lib.php:34` | sí |
| `hook_callbacks::after_require_login` | método | `classes/local/hook_callbacks.php:111` | sí |
| `access_sync::check_current_user` | método | `classes/local/access_sync.php:84` | sí |
| `forum::is_extended` | método | `classes/local/adapter/forum.php:128` | sí |
| `workshop::is_extended` | método | `classes/local/adapter/workshop.php:116` | sí |
| `forum::get_request_cm` | método | `classes/local/adapter/forum.php:351` | sí |
| `access_sync::apply` | método | `classes/local/access_sync.php:385` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Solo el estudiante con excepción publica tras la fecha límite | flujo principal | `tests/behat/student_overrides.feature:29` | pasa |
| Solo el estudiante con excepción envía tras el plazo | flujo principal | `tests/behat/student_overrides.feature:52` | pasa |
| La ampliación empieza en require_login sin cron | paso 1 | `tests/local/hook_callbacks_test.php:232` | pasa |
| La ampliación acaba en la página de envío sin cron | A1, A4 | `tests/local/hook_callbacks_test.php:248` | pasa |
| Profesores y no miembros no reciben rol | A2 | `tests/local/access_sync_test.php:163` | pasa |
| La ampliación sigue la fase del taller | A3 | `tests/local/workshop_overrides_test.php:106` | pasa |
| Un fallo no bloquea el foro | A5 | `tests/local/hook_callbacks_test.php:268` | pasa |
