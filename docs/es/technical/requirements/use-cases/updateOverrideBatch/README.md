---
id: UC-010
name: updateOverrideBatch
title: Cambiar excepciones desde otro sistema
actor: Integration
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: api
---

# UC-010 Cambiar excepciones desde otro sistema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/updateOverrideBatch/README.md) | [Diseño](../../../design/use-cases/updateOverrideBatch/README.md) | [Implementación](../../../implementation/use-cases/updateOverrideBatch/README.md) | [Pruebas](../../../implementation/use-cases/updateOverrideBatch/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Integración |
| Paquete | Servicios web |
| Objetivo | Cambiar algunos ajustes de excepciones existentes sin repetir el resto. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-010 |
| Entidades del dominio | Override, OverrideDate, Activity |

## Contexto

`local_modoverrides_update_overrides` encuentra cada excepción por su usuario o grupo.

Cómo se hace: [Gestionar excepciones por servicios web](page:guides/developers/manage-overrides-through-web-services).

## Precondiciones

- El usuario que llama puede gestionar las excepciones de cada actividad de la llamada.

## Postcondiciones

- Éxito: Las excepciones tienen los valores nuevos y conservan los ajustes no indicados.
- Fallo: No se cambia ninguna.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Envía los ajustes a cambiar de cada excepción. | Encuentra cada excepción y combina sus ajustes con los nuevos. |
| 2 |  | Las guarda en una transacción y devuelve sus ids. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Más de 100 excepciones. | Devuelve `wstoomanyoverrides`. | Fin |
| A2 | 1 | El usuario o grupo no tiene excepción o un valor no es válido. | Deshace y devuelve `wsoverrideerror`. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-007 | Las fechas se comprueban como las comprueban los ajustes de la actividad, con la fecha de la actividad donde la excepción no fija ninguna. |
| RN-010 | Una llamada de escritura al servicio web admite hasta 100 excepciones y las guarda todas o ninguna. |
| RN-011 | Una actualización cambia solo los ajustes indicados. Un ajuste indicado como `inherit`, o con el valor de la actividad, deja de estar cambiado. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
