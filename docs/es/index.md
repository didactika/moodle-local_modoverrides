---
title: Excepciones de actividad
summary: Excepciones de fechas por usuario y por grupo, como las del cuestionario y la tarea, para foros y talleres.
order: 1
---

Activity overrides (`local_modoverrides`) es un plugin local de Moodle que da a los foros y talleres las excepciones de usuario y de grupo que ya tienen los cuestionarios y las tareas. El profesor abre la página **Excepciones** de la actividad, elige un usuario o un grupo y fija sus propias fechas. Esos estudiantes pueden entonces publicar o enviar después de las fechas de la actividad, y ven sus propias fechas en la actividad, en la página del curso y en el calendario.

![Las excepciones de usuario de un foro, con las fechas de cada usuario y las acciones de cada excepción](asset:es/overrides-users.png)

> [!IMPORTANT]
> **Las excepciones dan más tiempo a los estudiantes, nunca menos.** Todos pueden publicar en un foro hasta su fecha límite, así que una excepción solo tiene efecto después de ella. Para cerrar un foro a todos salvo a algunos estudiantes o grupos, ponga la fecha límite del foro en el pasado y añada excepciones para ellos.

Funciona en Moodle 4.5 a 5.2, y en Moodle 5.3 con una línea propia. Consulte [Compatibilidad](page:reference/compatibility).

## Qué hace

| Actividad | Fechas de una excepción | Qué puede hacer el estudiante con ellas |
|---|---|---|
| Foro | Permitir publicar desde, fecha de entrega, fecha límite | Publicar después de la fecha límite del foro, dentro de sus propias fechas |
| Taller | Inicio y fecha límite de los envíos y de las evaluaciones | Enviar o evaluar fuera de las fechas del taller, en la fase actual |

- Una excepción de usuario prevalece sobre las de grupo, y varias excepciones de grupo se combinan. Consulte [Qué fechas recibe un estudiante](page:concepts/which-dates-apply).
- Una fecha que no puede dar más tiempo se guarda, se marca en la lista y se explica.
- Los [servicios web](page:reference/web-services) leen, crean, cambian y eliminan las excepciones de foros y talleres, y también de cuestionarios, tareas y lecciones.
- Las excepciones van en la copia de seguridad de la actividad, se eliminan al reiniciar el curso y entran en las solicitudes de privacidad de Moodle.

Otras actividades, como consulta, retroalimentación, SCORM o base de datos, comprueban sus fechas sin ninguna capacidad que permita a un usuario actuar fuera de ellas, así que no se pueden admitir sin cambiar el núcleo de Moodle.

## Encuentre su camino

| Usted | Empiece aquí |
|---|---|
| Da clase | [Inicio rápido](page:getting-started/quick-start) y después [Añadir o cambiar una excepción](page:guides/teachers/add-an-override) |
| Estudia | [Ver sus propias fechas](page:guides/students/see-your-dates) |
| Administra el sitio | [Instalación](page:getting-started/installation), [quién puede gestionar las excepciones](page:guides/administrators/choose-who-can-override) e [integraciones](page:guides/administrators/let-an-integration-manage-overrides) |
| Integra otro sistema | [Gestionar excepciones con servicios web](page:guides/developers/manage-overrides-through-web-services) |
