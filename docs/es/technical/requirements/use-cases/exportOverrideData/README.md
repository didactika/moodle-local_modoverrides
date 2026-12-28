---
id: UC-018
name: exportOverrideData
title: Exportar los datos de excepciones de una persona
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

# UC-018 Exportar los datos de excepciones de una persona

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/exportOverrideData/README.md) | [Diseño](../../../design/use-cases/exportOverrideData/README.md) | [Implementación](../../../implementation/use-cases/exportOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/exportOverrideData/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Datos del sitio |
| Objetivo | Responder a una solicitud de acceso a datos. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-017 |
| Entidades del dominio | Override, OverrideDate |

## Contexto

La herramienta de privacidad de Moodle pide al plugin los datos de la persona.

Cómo se hace: [Elegir quién ve y cambia las excepciones](page:guides/administrators/choose-who-can-override).

## Precondiciones

- Existe una solicitud de datos en Moodle.

## Postcondiciones

- Éxito: La exportación contiene las fechas de las excepciones de usuario, por actividad.
- Fallo: No se exporta nada.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Tramita una solicitud de acceso. | Escribe las fechas de cada excepción de usuario de la persona. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La persona solo tiene excepciones de grupo. | No exporta nada: las de grupo no tienen datos personales. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Solo se conservan las fechas distintas de las de la actividad, y al menos una debe serlo. Una fecha 0 significa sin fecha. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
