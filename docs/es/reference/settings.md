---
title: Ajustes y tareas
summary: Los ajustes, las tareas programadas y el rol del plugin.
order: 10
---

## Ajustes

El plugin no tiene ajustes: todo se hace en la página **Excepciones** de cada actividad.

## Tareas programadas

Están en **Administración del sitio > Servidor > Tareas programadas**.

| Tarea | Clase | Programación por defecto | Qué hace |
|---|---|---|---|
| **Aplicar excepciones de actividad** | `local_modoverrides\task\sync_overrides` | Cada minuto | Da y quita el rol a medida que se alcanzan las fechas |
| **Revisar los eventos de calendario de las excepciones de actividad** | `local_modoverrides\task\check_events` | Cada hora, en un minuto al azar | Repara los eventos del calendario de las actividades con excepciones |

La tarea puntual `local_modoverrides\task\repair_events` se ejecuta cuando una actividad, o una restauración, reconstruye los eventos de una actividad con excepciones.

## El rol Fechas de la actividad ampliadas

El plugin crea este rol, que permite `mod/forum:canoverridecutoff` y `mod/workshop:ignoredeadlines`. Lo asigna en la actividad a un estudiante mientras sus fechas se lo permiten y las de la actividad no. No se puede asignar a mano. Consulte [Cómo funciona](page:concepts/how-it-works).

## Reinicio del curso, copia de seguridad y restauración

- **Reinicio del curso:** se eliminan las excepciones de las actividades del curso, con sus roles y eventos del calendario. Un plugin local no puede añadir opciones al formulario de reinicio, así que siempre se eliminan.
- **Copia de seguridad y restauración:** las excepciones de grupo se incluyen siempre en la copia de una actividad, y las de usuario cuando se incluyen los datos de usuario.
