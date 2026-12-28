---
title: Resolución de problemas
summary: Los problemas habituales, sus causas y qué hacer.
order: 90
---

| Síntoma | Causa | Solución |
|---|---|---|
| La página **Excepciones** no está en el menú de la actividad | La actividad no es un foro ni un taller, o su rol no puede ver excepciones | Busque en **Más**; consulte [Permisos](page:reference/permissions) |
| Un cuestionario, una tarea o una lección abre su propia página de excepciones | Esas actividades tienen excepciones en Moodle y el plugin le lleva a ellas | Use esa página |
| «Esta actividad no admite excepciones» | La actividad no la admite el plugin ni tiene excepciones propias | Cambie las fechas de la actividad |
| Una fecha de una excepción tiene un icono de aviso | No amplía las fechas de la actividad, como una fecha límite anterior a la del foro | Ponga un fin posterior o un inicio anterior |
| Una excepción aparece atenuada y con un asterisco | El usuario no puede participar en la actividad o ya actúa fuera de sus fechas, como un profesor | Nada: elimínela si es un error |
| Un estudiante con una excepción no puede publicar ni enviar | Su inicio no ha llegado o su fin ha pasado, no está matriculado o el taller ha cambiado de fase | Revise las fechas, la matrícula y la fase |
| Una excepción anterior a la fecha límite del foro no parece hacer nada | Todos pueden publicar hasta la fecha límite del foro | Ponga la fecha límite del estudiante después de la del foro |
| El foro rechaza un mensaje cuando el estudiante lo envía | La fecha límite propia del estudiante pasó mientras escribía | Ponga una fecha límite posterior |
| Las fechas cambian solo un rato después de alcanzarse | El estudiante no ha abierto la actividad y el cron no se ejecuta cada minuto | Revise el [cron](https://docs.moodle.org/es/Cron) |
| El calendario muestra la fecha de la actividad a un estudiante con una excepción | Se reconstruyeron los eventos de la actividad y esperan la reparación en el siguiente cron | Compruebe que el cron se ejecuta |
| El rol **Fechas de la actividad ampliadas** no se puede asignar a mano | Solo lo asigna el plugin | Añada una excepción |

Para notificar un error o pedir una función, abra una [incidencia](https://github.com/didactika/moodle-local_modoverrides/issues) con sus versiones de Moodle y PHP, el tipo de actividad, las fechas de la actividad y de la excepción y los pasos para reproducirlo.
