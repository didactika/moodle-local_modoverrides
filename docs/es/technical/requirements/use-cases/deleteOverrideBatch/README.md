---
id: UC-011
name: deleteOverrideBatch
title: Borrar excepciones desde otro sistema
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: api
---

# UC-011 Borrar excepciones desde otro sistema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteOverrideBatch/README.md) | [Diseño](../../../design/use-cases/deleteOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/deleteOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideBatch/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Integración |
| Paquete | Servicios web |
| Objetivo | Quitar en una llamada las excepciones de usuarios o grupos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-011 |
| Entidades del dominio | Override, Activity |

## Contexto

`local_modoverrides_delete_overrides` borra como la página de borrado de cada actividad.

Cómo se hace: [Gestionar excepciones por servicios web](page:guides/developers/manage-overrides-through-web-services).

## Precondiciones

- El usuario que llama puede gestionar las excepciones de cada actividad de la llamada.

## Postcondiciones

- Éxito: Las excepciones ya no existen; se devuelven sus ids.
- Fallo: No se borra ninguna.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía curso, actividad y usuario o grupo de cada una. | Encuentra cada excepción y comprueba el acceso. |
| 2 |  | Las borra en una transacción y devuelve sus ids. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Más de 100 excepciones. | Devuelve `wstoomanyoverrides`. | Fin |
| A2 | 1 | El usuario o grupo no tiene excepción. | Deshace y devuelve `wsoverrideerror`. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Una persona solo ve y cambia las excepciones de los usuarios y grupos a los que tiene acceso en la actividad. |
| RN-010 | Una llamada de escritura al servicio web admite hasta 100 excepciones y las guarda todas o ninguna. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
