---
title: Añadir o cambiar una excepción
summary: El formulario de una excepción, sus botones, las comprobaciones que hace y los avisos sobre fechas que no dan más tiempo.
order: 20
---

Esta página es para profesores que pueden gestionar excepciones. El formulario se abre desde **Agregar excepción de usuario**, **Agregar excepción de grupo**, o el lápiz o el icono de copiar de una excepción en la [página Excepciones](page:guides/teachers/overrides-page). Es el mismo para usuarios y grupos.

1. En **Usuario de la excepción** (1), busque por nombre o correo, o elija un grupo en **Grupo de la excepción**.
2. Para abrir la publicación más tarde, marque **Habilitar** en **Permitir publicar desde** (2) y fije la fecha.
3. Fije la **Fecha límite** (3), o cualquier otra fecha que quiera cambiar.
4. **Volver a los valores de la actividad** (4) devuelve cada fecha a la de la actividad. No se guarda nada hasta que guarde.
5. Seleccione **Guardar** (5), o **Guardar e introducir otra excepción** para dar las mismas fechas a otra persona.

![El formulario de excepción de un foro: usuario (1), Permitir publicar desde (2), fecha límite (3), Volver a los valores (4) y Guardar (5)](asset:es/override-form.png)

## El usuario o el grupo

La lista contiene los usuarios que pueden participar en la actividad y aún no tienen excepción, o los grupos del curso, entre los que usted puede ver. Un usuario o un grupo tiene como mucho una excepción en cada actividad, y no se puede cambiar una vez guardada: para dar las mismas fechas a otra persona, copie la excepción.

## Las fechas

Cada fecha empieza siendo la de la actividad, y solo se guardan las que son distintas. Al menos una debe serlo. Si desmarca **Habilitar** en una fecha que la actividad tiene, el usuario o el grupo se queda sin ella: sin fecha límite, por ejemplo, puede publicar sin límite.

| Actividad | Fechas |
|---|---|
| Foro | **Permitir publicar desde**, **Fecha de entrega**, **Fecha límite** |
| Taller | **Abierto para envíos desde**, **Fecha límite de los envíos**, **Disponible para evaluación desde**, **Fecha límite para las evaluaciones** |

Lo que hace cada fecha está en [Foros](page:guides/teachers/forum) y [Talleres](page:guides/teachers/workshop). El formulario comprueba las fechas como los ajustes de la actividad. En un foro, la fecha límite debe ser posterior a la fecha desde la que se permite publicar y no anterior a la de entrega, y la de entrega no puede ser anterior a la fecha desde la que se permite publicar. En un taller, las fases no se pueden solapar.

La excepción se aplica al instante: el estudiante gana o pierde la prórroga sin esperar al cron.

## Avisos sobre fechas sin efecto

Una fecha que no da más tiempo, como una fecha límite anterior a la del foro, se guarda igualmente, y un aviso al guardar indica qué fecha es y por qué (1). La lista marca la fecha con un icono (2).

![La lista tras guardar una excepción con la fecha límite anterior a la del foro, con el aviso (1) y el icono junto a la fecha (2)](asset:es/override-warning.png)

1. Lea el aviso (1).
2. Busque la fecha marcada con el icono (2) y edite la excepción para poner una posterior a la de la actividad.
