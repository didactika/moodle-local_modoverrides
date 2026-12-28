---
id: UC-007
name: participateOutsideDates
title: Publicar o enviar fuera de las fechas de la actividad
actor: Student
package: StudentDates
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Publicar o enviar fuera de las fechas de la actividad

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/participateOutsideDates/README.md) | [Diseño](../../../design/use-cases/participateOutsideDates/README.md) | [Implementación](../../../implementation/use-cases/participateOutsideDates/README.md) | [Pruebas](../../../implementation/use-cases/participateOutsideDates/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Estudiante |
| Paquete | Fechas del estudiante |
| Objetivo | Publicar en un foro, o enviar o evaluar en un taller, dentro de sus fechas. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-007 |
| Entidades del dominio | Extension, DateWindow, Activity |

## Contexto

La actividad decide qué puede hacer el estudiante. El plugin le comprueba antes que la actividad y le da o le quita el rol **Fechas de la actividad ampliadas**.

Cómo se hace: [Ver sus fechas](page:guides/students/see-your-dates).

## Precondiciones

- Una excepción afecta al estudiante y las fechas de la actividad le bloquean.

## Postcondiciones

- Éxito: El estudiante tiene el rol en la actividad mientras sus fechas lo permiten, y actúa como siempre.
- Fallo: La actividad bloquea al estudiante como a todos.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre la actividad, desde la web o la aplicación. | Comprueba al estudiante y le da el rol antes de que la actividad mire los permisos. |
| 2 | Publica, envía o evalúa. | Comprueba de nuevo al enviar, y la actividad lo acepta. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Las fechas propias no lo permiten ahora. | Quita el rol si lo tiene; la actividad bloquea. | Fin |
| A2 | 1 | Usuario exento o no matriculado. | No da ningún rol. | Fin |
| A3 | 1 | El taller no está en la fase de la fecha. | No da ningún rol. | Fin |
| A4 | 2 | La petición llama a `require_login()` sin la actividad, como la página que envía un mensaje. | El adaptador encuentra la actividad en la petición. | Paso 2 |
| A5 | 1 | La comprobación falla. | Lo anota y deja al estudiante como estaba. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-006 | El rol nunca se da a quien no está matriculado, a quien puede ver o gestionar las excepciones ni a un administrador del sitio. |
| RN-012 | Un error del plugin nunca impide a un usuario abrir una actividad ni un cambio de grupos. |
| RN-013 | Solo el plugin asigna el rol **Fechas de la actividad ampliadas**: no se puede asignar a mano en ningún contexto. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
