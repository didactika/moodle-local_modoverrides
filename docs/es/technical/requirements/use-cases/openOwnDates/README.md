---
id: UC-006
name: openOwnDates
title: Ver mis fechas
actor: Student
package: StudentDates
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Ver mis fechas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openOwnDates/README.md) | [Diseño](../../../design/use-cases/openOwnDates/README.md) | [Implementación](../../../implementation/use-cases/openOwnDates/README.md) | [Pruebas](../../../implementation/use-cases/openOwnDates/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Estudiante |
| Paquete | Fechas del estudiante |
| Objetivo | Saber hasta cuándo puede actuar el estudiante en una actividad. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | DateWindow, Override, CalendarEvent, Activity |

## Contexto

La página del curso, la de la actividad, el calendario y la línea de tiempo muestran las fechas del estudiante en lugar de las de la actividad.

Cómo se hace: [Ver sus fechas](page:guides/students/see-your-dates).

## Precondiciones

- El estudiante está matriculado y existe una excepción suya o de su grupo.

## Postcondiciones

- Éxito: El estudiante ve sus fechas. La página del curso no cambia ningún rol.
- Fallo: El estudiante ve las fechas de la actividad.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre la página del curso. | Muestra sus fechas en los foros y talleres con excepción. |
| 2 | Abre una de las actividades. | Muestra sus fechas en la cabecera de la actividad. |
| 3 | Abre el calendario. | Moodle muestra los eventos de la excepción en lugar de los de la actividad. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Ninguna excepción afecta al estudiante. | Muestra las fechas de la actividad. | Fin |
| A2 | 2 | La fecha límite del foro ha pasado y el estudiante empieza más tarde. | Oculta el aviso del foro e indica cuándo podrá publicar. | Fin |
| A3 | 2 | Un debate de foro con una fecha de entrega distinta de la del foro. | Muestra el aviso de entrega con la fecha del estudiante. | Fin |
| A4 | 1 | El plugin falla. | Muestra las fechas de la actividad y anota el error en depuración. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-003 | La excepción de usuario prevalece. Las fechas que no fija salen de las excepciones de sus grupos, y las que ningún grupo fija, de la actividad. |
| RN-004 | Varias excepciones de grupo dan el inicio más temprano, donde uno sin fijar cuenta como la fecha de la actividad, y el fin más tardío entre las que lo fijan. Sin fecha gana a cualquier fecha. |
| RN-006 | El rol nunca se da a quien no está matriculado, a quien puede ver o gestionar las excepciones ni a un administrador del sitio. |
| RN-012 | Un error del plugin nunca impide a un usuario abrir una actividad ni un cambio de grupos. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
