---
id: UC-009
name: createOverrideBatch
title: Crear excepciones desde otro sistema
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: api
---

# UC-009 Crear excepciones desde otro sistema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createOverrideBatch/README.md) | [Diseño](../../../design/use-cases/createOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/createOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/createOverrideBatch/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Integración |
| Paquete | Servicios web |
| Objetivo | Dar fechas a muchos usuarios o grupos en una llamada, en cualquiera de los cinco tipos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009 |
| Entidades del dominio | Override, OverrideDate, Activity |

## Contexto

`local_modoverrides_create_overrides` guarda cada excepción como lo hace el formulario de su actividad, con sus comprobaciones, eventos y registros.

Cómo se hace: [Gestionar excepciones por servicios web](page:guides/developers/manage-overrides-through-web-services).

## Precondiciones

- El usuario que llama puede gestionar las excepciones de cada actividad de la llamada.

## Postcondiciones

- Éxito: Existen todas las excepciones de la llamada; los ids se devuelven en el orden dado.
- Fallo: No se guarda ninguna.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía una lista de excepciones con sus ajustes. | Abre una sola transacción para toda la lista. |
| 2 |  | Para cada una comprueba la capacidad, el usuario o grupo y los ajustes, y la guarda. |
| 3 |  | Devuelve `cmid`, `modname` e `id` de cada una. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Más de 100 excepciones. | Devuelve `wstoomanyoverrides`. | Fin |
| A2 | 2 | Una excepción no es válida o no está permitida. | Deshace todo y devuelve `wsoverrideerror` con su posición. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Una excepción es de un usuario o de un grupo, nunca de ambos, y cada usuario o grupo tiene como máximo una en cada actividad. |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. |
| RN-007 | Las fechas se comprueban como las comprueban los ajustes de la actividad, con la fecha de la actividad donde la excepción no fija ninguna. |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |
| RN-010 | Una llamada de escritura al servicio web admite hasta 100 excepciones y las guarda todas o ninguna. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
