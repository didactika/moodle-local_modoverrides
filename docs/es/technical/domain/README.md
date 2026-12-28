---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Modelo de dominio

## Propósito

El cuestionario y la tarea permiten dar a un usuario o a un grupo otras fechas; los foros y los talleres, no. Excepciones de actividad se lo añade y deja que otro sistema gestione las excepciones de las cinco actividades. Este modelo nombra los conceptos que hay detrás; las palabras están en el [glosario](./glossary.md).

## Jerarquía de entidades

La posición vertical de una entidad expresa su importancia para el objetivo del proyecto. No es herencia ni composición UML.

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo: el proyecto no puede existir sin ellas | Excepción | El plugin existe para dar otras fechas. |
| 2 | Estructurales: dependen directamente del núcleo | Fecha de excepción, Actividad del curso, Ampliación | Una excepción fija fechas de una actividad y se aplica como una ampliación. |
| 3 | Detalle: cualifican o especializan el nivel 2 | Fechas del usuario, Evento de calendario | Lo que el usuario obtiene y ve. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio simplificado](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos clave | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| Excepción | 1 | La excepción de un usuario o de un grupo en una actividad. | `cmid`, `userid`, `groupid` | Ninguno. |
| Fecha de excepción | 2 | Una fecha que fija una excepción. La que no fija se hereda. | `name`, `value` | Ninguno. |
| Actividad del curso | 2 | Un foro o un taller, con excepciones del plugin; un cuestionario, tarea o lección, con las de Moodle, accesibles solo por los servicios web. | tipo y fechas | Sus demás ajustes son de Moodle. |
| Ampliación | 2 | El rol **Fechas de la actividad ampliadas**, asignado a un usuario en una actividad. | `roleid`, `userid`, `component` | Es una asignación de rol de Moodle. |
| Fechas del usuario | 3 | Las fechas efectivas de un usuario, calculadas cuando hacen falta. | un valor por fecha | No se guarda. |
| Evento de calendario | 3 | Un evento de Moodle de una fecha de excepción, con prioridad. | `userid`, `groupid`, `priority`, `visible` | Nombre y texto son los de la actividad. |

## Reglas de negocio

| ID | Regla | Entidades | Fuente |
| --- | --- | --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. | Excepción | `classes/local/override_manager.php:232`, `classes/local/override_manager.php:270` |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. | Excepción, Fecha de excepción | `classes/local/override_manager.php:316`, `classes/local/override_manager.php:225` |
| RN-003 | La excepción de usuario prevalece. Las fechas que no fija salen de las excepciones de sus grupos, y las que ningún grupo fija, de la actividad. | Fechas del usuario | `classes/local/window.php:45` |
| RN-004 | Varias excepciones de grupo dan el inicio más temprano, donde uno sin fijar cuenta como la fecha de la actividad, y el fin más tardío entre las que lo fijan. Sin fecha gana a cualquier fecha. | Fechas del usuario | `classes/local/window.php:71`, `classes/local/window.php:82` |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. | Ampliación | `classes/local/adapter/forum.php:130`, `classes/local/adapter/workshop.php:116` |
| RN-006 | El rol nunca se da a quien no está matriculado, a quien puede ver o gestionar las excepciones ni a un administrador del sitio. | Ampliación | `classes/local/access_sync.php:247`, `classes/local/access_sync.php:35` |
| RN-007 | Las fechas se comprueban como las comprueban los ajustes de la actividad, con la fecha de la actividad donde la excepción no fija ninguna. | Excepción, Actividad del curso | `classes/local/override_manager.php:259`, `classes/local/adapter/forum.php:90`, `classes/local/adapter/workshop.php:79` |
| RN-008 | Una fecha con evento de calendario recibe uno para el usuario o el grupo, con prioridad. Sin fecha recibe un evento oculto. | Evento de calendario | `classes/local/calendar.php:176`, `classes/local/calendar.php:255` |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. | Excepción | `classes/local/override_manager.php:630`, `classes/local/override_handler/base.php:248` |
| RN-010 | Una llamada de escritura al servicio web admite hasta 100 excepciones y las guarda todas o ninguna. | Excepción | `classes/external/override_function.php:43`, `classes/external/override_function.php:101` |
| RN-011 | Una actualización cambia solo los ajustes indicados. Un ajuste indicado como `inherit`, o con el valor de la actividad, deja de estar cambiado. | Excepción, Fecha de excepción | `classes/local/override_handler/base.php:193` |
| RN-012 | Un error del plugin nunca impide a un usuario abrir una actividad ni un cambio de grupos. | Ampliación | `classes/local/hook_callbacks.php:170`, `classes/local/hook_callbacks.php:145` |
| RN-013 | Solo el plugin asigna el rol **Fechas de la actividad ampliadas**: no se puede asignar a mano en ningún contexto. | Ampliación | `classes/local/roles.php:55`, `classes/local/access_sync.php:385` |
| RN-014 | Reiniciar un curso elimina todas las excepciones de sus actividades. Dar de baja la matrícula las conserva. | Excepción | `classes/observer.php:139`, `classes/observer.php:123` |

## Ciclos de vida

![Ciclo de vida de una ampliación](./entity-states/entity-states.svg)
