---
title: Privacidad
summary: Qué guarda el plugin, para qué y cuándo se elimina.
order: 30
---

## Qué se guarda

| Dato | Para qué |
|---|---|
| De una excepción de usuario: la actividad, el usuario y las fechas que fija | Darle sus propias fechas |
| Eventos del calendario de la excepción | Que el calendario muestre sus fechas |
| Una asignación de rol en la actividad, mientras dura la prórroga | Permitirle actuar después de las fechas de la actividad |

Una excepción de grupo no guarda datos de usuarios. Crear, cambiar y eliminar una excepción queda en los registros de Moodle.

## Qué sale del sitio

Nada. El plugin no envía datos a servicios externos.

## Cuándo se elimina

Al eliminar la excepción, el usuario, la actividad o el curso, al reiniciar el curso y al desinstalar el plugin. Las excepciones de un usuario dado de baja se conservan, como en el cuestionario y la tarea, y vuelven a aplicarse si regresa.

Las solicitudes de privacidad de Moodle pueden exportar y eliminar las excepciones de usuario.
