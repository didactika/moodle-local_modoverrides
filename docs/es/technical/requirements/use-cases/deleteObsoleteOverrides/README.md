---
id: UC-014
name: deleteObsoleteOverrides
title: Borrar las excepciones que ya no corresponden
actor: System
package: Upkeep
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: api
---

# UC-014 Borrar las excepciones que ya no corresponden

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteObsoleteOverrides/README.md) | [Diseño](../../../design/use-cases/deleteObsoleteOverrides/README.md) | [Implementación](../../../implementation/use-cases/deleteObsoleteOverrides/README.md) | [Pruebas](../../../implementation/use-cases/deleteObsoleteOverrides/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Mantenimiento |
| Objetivo | No conservar excepciones de un grupo, actividad o usuario borrados, ni de un periodo de curso pasado. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-014 |
| Entidades del dominio | Override, Extension, CalendarEvent |

## Contexto

Moodle anuncia los borrados y el reinicio de curso.

Cómo se hace: [Solución de problemas](page:guides/troubleshooting).

## Precondiciones

- Se borra algo con excepciones, o se reinicia un curso.

## Postcondiciones

- Éxito: Las excepciones obsoletas, sus eventos y roles desaparecen.
- Fallo: Las excepciones se mantienen.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Anuncia el borrado de un grupo, actividad, contenido de curso o usuario. | Borra las excepciones que dependen de ello, con sus fechas. |
| 2 |  | Actualiza roles y calendario donde la actividad continúa. |
| 3 |  | Registra el borrado de cada excepción quitada con un grupo o un usuario. Las quitadas con una actividad no tienen registro propio, porque el borrado de la actividad ya queda registrado. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Se reinicia un curso. | Borra todas las excepciones de sus actividades, sin un registro por cada una. | Paso 2 |
| A2 | 1 | Se borra un grupo y el plugin falla. | Lo anota sin detener el borrado. | Fin |
| A3 | 3 | Una actividad ya no existe, o falla el registro de sus excepciones. | La salta, anotando el fallo, y registra las de las demás actividades. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-012 | Un error del plugin nunca impide a un usuario abrir una actividad ni un cambio de grupos. |
| RN-014 | Reiniciar un curso elimina todas las excepciones de sus actividades. Dar de baja la matrícula las conserva. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
