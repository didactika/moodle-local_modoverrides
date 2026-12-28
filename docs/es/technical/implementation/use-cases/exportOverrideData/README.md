---
id: UC-018
name: exportOverrideData
title: Exportar los datos de excepciones de una persona
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Exportar los datos de excepciones de una persona — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/exportOverrideData/README.md) | [Análisis](../../../analysis/use-cases/exportOverrideData/README.md) | [Diseño](../../../design/use-cases/exportOverrideData/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/exportOverrideData/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/exportOverrideData/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `provider::get_contexts_for_userid` | método | `classes/privacy/provider.php:62` | sí |
| `provider::export_user_data` | método | `classes/privacy/provider.php:88` | sí |
| `provider::get_metadata` | método | `classes/privacy/provider.php:47` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Contextos y usuarios de los datos | paso 1 | `tests/privacy/provider_test.php:68` | pasa |
| Exportación de las fechas | flujo principal | `tests/privacy/provider_test.php:79` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
