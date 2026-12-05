---
title: Ajustes y capacidades
summary: Quién puede ver y cambiar las excepciones, el rol del plugin, sus tareas programadas y qué hacen con las excepciones el reinicio del curso, la copia de seguridad y la privacidad.
order: 10
---

## Ajustes

El plugin no tiene ajustes: todo se hace en la página **Excepciones** de cada actividad.

## Capacidades

| Capacidad | Quién la tiene por defecto | Qué permite |
|---|---|---|
| `local/modoverrides:viewoverrides` | Profesor sin permiso de edición, Profesor, Gestor | Ver las excepciones de una actividad. |
| `local/modoverrides:manageoverrides` | Profesor, Gestor | Añadir, editar, copiar y eliminar excepciones. |

Las dos se comprueban en la actividad, así que se pueden cambiar para una actividad en sus **Permisos**. Un usuario que solo puede ver no recibe los botones que cambian algo.

## El rol Fechas de la actividad ampliadas

El plugin crea el rol **Fechas de la actividad ampliadas**, que permite `mod/forum:canoverridecutoff` y `mod/workshop:ignoredeadlines`, las capacidades que los profesores ya usan para actuar fuera de las fechas. El plugin lo asigna en la actividad a un estudiante mientras sus propias fechas se lo permiten y las de la actividad no, y lo quita cuando ya no lo necesita. No se puede asignar manualmente. Consulte [Cómo funciona](page:concepts/how-it-works).

## Tareas programadas

Están en **Administración del sitio > Servidor > Tareas programadas**.

| Tarea | Programación por defecto | Qué hace |
|---|---|---|
| **Aplicar excepciones de actividad** | Cada minuto | Asigna y quita el rol a medida que se alcanzan las fechas. |
| **Revisar los eventos de calendario de las excepciones de actividad** | Cada hora | Repara los eventos de calendario de las actividades con excepciones. |

## Reinicio del curso, copia de seguridad y privacidad

- **Reiniciar curso:** se eliminan las excepciones de las actividades del curso, con sus roles y eventos de calendario, como hacen por defecto el cuestionario y la tarea. Un plugin local no puede añadir opciones al formulario de reinicio, así que siempre se eliminan.
- **Copia de seguridad y restauración:** las excepciones de grupo siempre se incluyen en la copia de seguridad de una actividad, y las de usuario cuando se incluyen los datos de usuario.
- **Privacidad:** el plugin guarda las fechas cambiadas para cada usuario, y da a los usuarios con excepción sus propios eventos de calendario y el rol. Estos datos se pueden exportar y eliminar desde las solicitudes de privacidad de Moodle.
