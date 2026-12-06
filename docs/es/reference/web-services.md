---
title: Servicios web
summary: Obtener, crear, actualizar y eliminar excepciones desde otros sistemas, en foros y talleres, y en cuestionarios, tareas y lecciones.
order: 20
---

Cuatro funciones obtienen, crean, actualizan y eliminan las excepciones de usuario y de grupo de una actividad. Funcionan en foros y talleres, y en cuestionarios, tareas y lecciones a través de sus propias excepciones de Moodle, así que otro sistema puede gestionar todas las excepciones con las mismas llamadas. Añádalas a un servicio externo y autorice a un usuario que tenga la capacidad de la actividad.

| Función | Tipo | Qué hace |
|---|---|---|
| `local_modoverrides_get_overrides` | lectura | Las excepciones de una actividad, o de un usuario o grupo. |
| `local_modoverrides_create_overrides` | escritura | Crear excepciones. |
| `local_modoverrides_update_overrides` | escritura | Cambiar excepciones. |
| `local_modoverrides_delete_overrides` | escritura | Eliminar excepciones. |

## Qué excepción

Cada excepción se indica con `courseid`, la actividad con `cmid` o con su `idnumber` en el curso, y `userid` o `groupid`. Una nueva excepción debe ser para un usuario matriculado o un grupo del curso, y el usuario que llama debe poder acceder a ese usuario o grupo.

## Los ajustes

Crear y actualizar también reciben `settings`, una lista de `name` y `value`.

| Actividad | Ajustes | Capacidad |
|---|---|---|
| Foro | `allowpostingfrom`, `duedate`, `cutoffdate` | `local/modoverrides:manageoverrides` |
| Taller | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend` | `local/modoverrides:manageoverrides` |
| Cuestionario | `timeopen`, `timeclose`, `timelimit`, `attempts`, `password` | `mod/quiz:manageoverrides` |
| Tarea | `allowsubmissionsfromdate`, `duedate`, `cutoffdate`, `timelimit` | `mod/assign:manageoverrides` |
| Lección | `available`, `deadline`, `timelimit`, `review`, `maxattempts`, `retake`, `password` | `mod/lesson:manageoverrides` |

- Las fechas son marcas de tiempo, y 0 significa sin fecha.
- El límite de tiempo de una tarea solo se puede indicar cuando los límites de tiempo están habilitados.
- En las lecciones, `review` y `retake` son 0 (no) o 1 (sí), `maxattempts` va de 0 (ilimitados) a 10 como en el formulario, y una `password` vacía deja entrar al usuario o grupo sin la contraseña de la lección.

## Las reglas

- **Las mismas reglas que los formularios.** Las excepciones se guardan como las guarda el formulario de excepciones de cada actividad, con las mismas comprobaciones, eventos de calendario y registros.
- **Actualizaciones parciales.** Actualizar solo cambia los ajustes indicados. Un ajuste indicado como `inherit`, o con el valor de la actividad, deja de estar cambiado, y el usuario o grupo recibe el valor de la actividad. Al crear, `inherit` equivale a no indicar el ajuste. Si una excepción se quedara sin ningún ajuste, el error es el mismo que en el formulario. La contraseña de un cuestionario o una lección no puede ser `inherit`.
- **Todo o nada.** Las excepciones de una llamada se guardan juntas: si una falla, no se guarda ninguna. Todo error llega como `wsoverrideerror`, que indica qué excepción falló, el código del error original y su mensaje, como `Error in overrides[1] (nopermissions): ...`.
- **Hasta 100 excepciones por llamada.** Más deben enviarse en varias llamadas, o la llamada falla con `wstoomanyoverrides` y no se guarda nada.
- **Resultados en orden.** Cada función devuelve el `cmid`, el `modname` y el `id` de cada excepción, en el orden indicado. El id es el de la tabla de excepciones de la actividad.

## Obtener las excepciones

`local_modoverrides_get_overrides` recibe `courseid`, la actividad por `cmid` o `idnumber`, y opcionalmente un `userid` o un `groupid` para obtener solo su excepción. Devuelve las excepciones de los usuarios y grupos a los que puede acceder el usuario que llama, cada una con:

- su `cmid`, `modname` e `id`;
- `userid` (0 para un grupo) y `groupid` (0 para un usuario);
- cada ajuste que se puede cambiar en la actividad, con el `value` que se aplica y si se hereda (`inherited`) de la actividad.

Necesita la capacidad de ver las excepciones (`local/modoverrides:viewoverrides` o `mod/quiz:viewoverrides`) o de gestionarlas. Se devuelven las contraseñas de las excepciones, como hace `mod_quiz_get_overrides`, pero la contraseña de la actividad, cuando se hereda, solo se devuelve a quienes pueden gestionar las excepciones.
