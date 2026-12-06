---
title: Solución de problemas
summary: Los problemas habituales y lo que los causa.
order: 90
---

| Problema | Posible causa |
|---|---|
| La página **Excepciones** no está en el menú **Más** | La actividad no es un foro ni un taller, o no tiene `local/modoverrides:viewoverrides` |
| Un cuestionario, una tarea o una lección abre su propia página de excepciones | Es lo esperado: esas actividades tienen excepciones en Moodle, y el plugin le lleva a ellas |
| «Esta actividad no admite excepciones.» | La actividad no la admite el plugin ni tiene excepciones propias en Moodle |
| Una fecha de una excepción está marcada con un icono de aviso | No puede ampliar las fechas de la actividad, como una fecha límite anterior a la del foro, así que no tiene efecto. El icono explica por qué |
| Una excepción aparece atenuada y marcada con un asterisco | El usuario no puede participar en la actividad, o ya actúa fuera de sus fechas, como un profesor |
| Un estudiante con excepción sigue sin poder publicar o enviar | Aún no ha llegado su propio inicio o ya pasó su fin, no está matriculado en el curso, o el taller ha cambiado de fase |
| Una excepción anterior a la fecha límite del foro parece no hacer nada | Es lo esperado: todos pueden publicar hasta la fecha límite del foro, así que la excepción solo importa después |
| «Lo sentimos, no puede enviar mensajes a este foro» al enviar un mensaje | La fecha límite propia del estudiante pasó mientras escribía. El foro la comprueba al enviar el mensaje, para todos los estudiantes |
| El calendario muestra la fecha de la actividad a un estudiante con excepción | Los eventos de la actividad se reconstruyeron y esperan la reparación del siguiente cron. Compruebe que el cron se ejecuta |
| El rol **Fechas de la actividad ampliadas** no se puede asignar manualmente | Es lo esperado: solo lo asigna el plugin |

Para informar de un error o pedir una función, abra una [incidencia](https://github.com/didactika/moodle-local_modoverrides/issues) con sus versiones de Moodle y PHP, el tipo de actividad, las fechas de la actividad y de la excepción, y los pasos que reproducen el problema.
