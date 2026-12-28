---
id: UC-016
name: backupOverrides
title: Incluir las excepciones de una actividad en una copia
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Incluir las excepciones de una actividad en una copia — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/backupOverrides/README.md) | [Análisis](../../../analysis/use-cases/backupOverrides/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/backupOverrides/README.md) | [Pruebas](../../../implementation/use-cases/backupOverrides/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/backupOverrides/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `backup_local_modoverrides_plugin` | copia | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `define_module_plugin_structure()` | actividad, `userinfo` | excepciones en la copia | — |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_modoverrides`, `local_modoverrides_date` | lectura |
