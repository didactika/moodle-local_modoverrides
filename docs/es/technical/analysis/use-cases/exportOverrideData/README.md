---
id: UC-018
name: exportOverrideData
title: Exportar los datos de excepciones de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Exportar los datos de excepciones de una persona — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportOverrideData/README.md) | **Análisis** | [Diseño](../../../design/use-cases/exportOverrideData/README.md) | [Implementación](../../../implementation/use-cases/exportOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/exportOverrideData/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/exportOverrideData/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| PrivacyApi | frontera | La API que usa el actor. |
| OverrideController | control | Busca y escribe las excepciones de usuario. |
| Override | entidad | Las fechas de un usuario o grupo en una actividad. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La consulta no encuentra contexto. |

## Colaboración

![Colaboración](./collaboration.svg)
