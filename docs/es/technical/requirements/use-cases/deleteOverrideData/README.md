---
id: UC-019
name: deleteOverrideData
title: Borrar los datos de excepciones de personas
actor: Administrator
package: SiteData
status: draft
origin: code
sourceOfTruth: code
requirement: RF-017
includes:
extends:
entryPoints:
interface: api
---

# UC-019 Borrar los datos de excepciones de personas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteOverrideData/README.md) | [Diseño](../../../design/use-cases/deleteOverrideData/README.md) | [Implementación](../../../implementation/use-cases/deleteOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/deleteOverrideData/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Datos del sitio |
| Objetivo | Responder a una solicitud de supresión. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-017 |
| Entidades del dominio | Override, Extension, CalendarEvent |

## Contexto

La herramienta de privacidad de Moodle borra excepciones de usuario de una persona, de varias o de una actividad entera.

Cómo se hace: [Elegir quién ve y cambia las excepciones](page:guides/administrators/choose-who-can-override).

## Precondiciones

- Existe en Moodle una solicitud de supresión o un contexto caducado.

## Postcondiciones

- Éxito: Las excepciones de usuario desaparecen, con sus roles y eventos.
- Fallo: No cambia nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Tramita una solicitud de supresión. | Borra las excepciones de usuario de la persona en cada actividad y vuelve a aplicar el resto. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Se purga la actividad entera. | Borra todas las de usuario de la actividad; las de grupo quedan. | Fin |
| A2 | 1 | Varias personas de una actividad. | Borra las suyas. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-005 | Una excepción solo amplía. El usuario recibe el rol solo mientras las fechas de la actividad le bloquean y las suyas le dejan. |
| RN-008 | Una fecha con evento de calendario recibe uno para el usuario o el grupo, con prioridad. Sin fecha recibe un evento oculto. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
