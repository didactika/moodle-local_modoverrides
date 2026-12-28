---
title: Cómo funciona
summary: El rol que permite a un estudiante actuar fuera de las fechas de la actividad, cuándo se da y se quita, los eventos del calendario y qué pasa con los usuarios dados de baja.
order: 20
---

Las actividades no tienen ningún punto de enganche para decidir quién puede actuar después de sus fechas. Mientras las fechas de la actividad bloquean a un estudiante y sus propias fechas se lo permiten, el plugin le da el rol **Fechas de la actividad ampliadas** en la actividad. El rol permite las capacidades que los profesores ya usan para actuar fuera de las fechas:

| Actividad | Capacidad del rol |
|---|---|
| Foro | `mod/forum:canoverridecutoff` |
| Taller | `mod/workshop:ignoredeadlines` |

Solo el plugin asigna el rol: no se puede asignar manualmente.

## Cuándo se da y se quita el rol

- **Cuando algo cambia.** El rol se actualiza cuando se guarda o se elimina una excepción, cuando cambian los miembros de un grupo, cuando se actualiza la actividad, cuando el taller cambia de fase y cuando un usuario vuelve a matricularse en el curso.
- **Cada minuto.** La tarea programada **Aplicar excepciones de actividad** da y quita el rol a medida que se alcanzan las fechas. Lleva su propia hora, así que las fechas alcanzadas mientras el cron estaba parado se aplican en su siguiente ejecución.
- **A tiempo, incluso sin cron.** Cada vez que la actividad comprueba el acceso del usuario (sus páginas, los formularios que envía y los servicios web de la aplicación móvil), el plugin comprueba al usuario actual en esa actividad, así que su prórroga empieza y termina a tiempo.

## Las fechas que ve el estudiante

El estudiante ve sus propias fechas en la página de la actividad, en la página del curso, en el calendario y en la línea de tiempo. En la aplicación móvil, los eventos del calendario muestran sus fechas, y las fechas que aparecen en la actividad son las de la actividad.

Como en las excepciones del cuestionario y de la tarea, cada fecha de una excepción con evento de calendario recibe su propio evento para el usuario o el grupo, así que Moodle muestra a cada estudiante su propia fecha. Cuando la actividad, o una restauración, reconstruye los eventos de una actividad con excepciones, el plugin los repara en el siguiente cron, y la tarea programada **Revisar los eventos de calendario de las excepciones de actividad** revisa cada hora todas las actividades con excepciones.

El foro muestra sus avisos «Se ha alcanzado la fecha límite para publicar en este foro» y el de la fecha de entrega desde el núcleo de Moodle, sin que un plugin pueda cambiarlos. Cuando no se aplican al estudiante, el plugin los oculta antes de que se vean. A un estudiante cuyas fechas empiezan después de la fecha límite del foro se le indica en su lugar desde cuándo puede publicar.

## Usuarios dados de baja y eliminados

Cuando se da de baja a un usuario, Moodle le quita sus roles, también este, y el plugin no se lo devuelve mientras no esté matriculado. Sus excepciones se conservan, como en el cuestionario y la tarea, y vuelven a aplicarse si regresa. Eliminar un usuario o un curso elimina sus excepciones.

## Los errores nunca bloquean a nadie

Un error del plugin nunca impide a un usuario abrir una actividad, ni a un profesor cambiar los grupos. Se informa en los mensajes de depuración de Moodle, y el cambio se aplica en la siguiente visita o con la tarea programada.
