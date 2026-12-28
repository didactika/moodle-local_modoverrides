---
id: UC-018
name: exportOverrideData
title: Exportar los datos de excepciones de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Exportar los datos de excepciones de una persona — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportOverrideData/README.md) | [Análisis](../../../analysis/use-cases/exportOverrideData/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/exportOverrideData/README.md) | [Pruebas](../../../implementation/use-cases/exportOverrideData/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/exportOverrideData/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `provider::get_contexts_for_userid` | método | `classes/privacy/provider.php:62` |
| `provider::export_user_data` | método | `classes/privacy/provider.php:88` |
| `provider::get_metadata` | método | `classes/privacy/provider.php:47` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `core_privacy` provider | usuario y contextos | fechas de las excepciones | — |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | lectura |
