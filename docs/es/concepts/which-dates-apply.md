---
title: Qué fechas recibe un estudiante
summary: Una excepción solo da más tiempo, la excepción de usuario prevalece sobre la de sus grupos, las de grupo se combinan y los profesores nunca se ven afectados.
order: 10
---

## Una excepción solo da más tiempo

Una excepción puede ampliar las fechas de una actividad, nunca restringirlas. Todos pueden publicar en un foro hasta su fecha límite, así que una excepción de foro solo tiene efecto después de ella: el estudiante sigue publicando hasta su propia fecha límite, o sin límite si su excepción no tiene. En un taller, una excepción permite al estudiante enviar o evaluar fuera de las fechas del taller, mientras el taller está en la fase que lo permite.

| Fecha de la excepción | Da más tiempo cuando |
|---|---|
| **Fecha límite** del foro | Es posterior a la fecha límite del foro |
| **Permitir publicar desde** del foro | El foro tiene fecha límite y el inicio no es anterior a ella: antes, todos pueden publicar |
| **Fecha de entrega** del foro | Siempre: solo cambia la fecha que ve el estudiante, y se puede seguir publicando después |
| Fechas de inicio del taller | Son anteriores a las del taller |
| Fechas límite del taller | Son posteriores a las del taller, y el taller sigue en esa fase |

Una fecha que daría menos tiempo se guarda igualmente, pero no tiene efecto: el profesor ve un aviso al guardarla y un icono junto a ella en la lista de excepciones. Consulte [Avisos sobre fechas sin efecto](page:guides/teachers/add-an-override#avisos-sobre-fechas-sin-efecto).

Para cerrar un foro a todos salvo a algunos estudiantes o grupos, ponga la fecha límite del foro en el pasado y añada excepciones para ellos.

## La excepción de usuario prevalece

Cuando un estudiante tiene una excepción de usuario, se aplican sus fechas. Las fechas que no fija vienen de los grupos del estudiante, y las que no fija ningún grupo vienen de la actividad.

## Las excepciones de grupo se combinan

Un estudiante de varios grupos con excepciones recibe el inicio más temprano y el fin más tardío de ellas. Sin fecha de fin prevalece sobre cualquier fecha, así que una excepción de grupo sin fecha límite permite al estudiante publicar sin límite.

## Los profesores nunca se ven afectados

Los usuarios que pueden ver o gestionar las excepciones (`local/modoverrides:viewoverrides` o `local/modoverrides:manageoverrides`) y los administradores del sitio ya actúan fuera de las fechas de la actividad, así que sus excepciones no se aplican. Tampoco tiene efecto la excepción de un usuario que no puede participar en la actividad, por ejemplo porque una restricción de acceso se la oculta. En la lista de excepciones de usuario, sus excepciones aparecen atenuadas y marcadas con un asterisco, con una nota bajo la lista.
