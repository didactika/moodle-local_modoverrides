---
title: Permisos
summary: Las capacidades del plugin y los roles que las tienen por defecto.
order: 20
---

| Capacidad | Nombre | Contexto | Roles por defecto | Qué permite |
|---|---|---|---|---|
| `local/modoverrides:viewoverrides` | Ver excepciones de actividad | Actividad | Profesor sin permiso de edición, Profesor, Gestor | Ver las excepciones de una actividad |
| `local/modoverrides:manageoverrides` | Gestionar excepciones de actividad | Actividad | Profesor, Gestor | Añadir, editar, copiar y eliminar excepciones |

Al instalar el plugin, Moodle copia los permisos de `mod/quiz:viewoverrides` y `mod/quiz:manageoverrides`, así que un sitio que los haya cambiado obtiene los mismos. La tabla muestra los de un sitio estándar.

Quien solo puede ver no tiene los botones que cambian algo. Un usuario con cualquiera de las dos capacidades, y un administrador del sitio, nunca se ve afectado por las excepciones.

En grupos separados, `moodle/site:accessallgroups` decide si un profesor ve las excepciones de todos los grupos. Los servicios web necesitan además `webservice/rest:use` y, para cuestionarios, tareas y lecciones, su propia capacidad `mod/...:manageoverrides`.
