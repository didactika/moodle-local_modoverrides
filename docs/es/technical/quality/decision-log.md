---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisiones e ideas descartadas

## Decisiones

| ID | Fecha | Decisión | Motivo |
| --- | --- | --- | --- |
| DEC-001 | 2026-11-05 | Una ampliación es un rol con la capacidad que ya usa el profesorado para actuar fuera de las fechas. | Las actividades no tienen un gancho para decidir quién actúa tras sus fechas. |
| DEC-002 | 2026-11-05 | Un adaptador por módulo reúne lo propio de cada uno. | Excepciones, grupos, roles, eventos y copias quedan en común. |
| DEC-003 | 2026-11-05 | Cada fecha de una excepción es una fila de su tabla. | La fecha sin fijar se hereda, y cada módulo tiene fechas distintas. |
| DEC-004 | 2026-11-05 | Eventos de calendario con prioridad, como las excepciones de cuestionario y tarea. | Así Moodle muestra a cada usuario su fecha. |
| DEC-005 | 2026-11-06 | Los servicios web guardan las excepciones del núcleo como sus páginas. | Otro sistema gestiona todas las excepciones con las mismas llamadas. |

## Descartado

| Idea | Por qué se descartó |
| --- | --- |
| Excepciones para consulta, encuesta, SCORM o base de datos. | No hay capacidad para actuar fuera de sus fechas sin modificar Moodle. |
| Usar la última ejecución de la tarea de Moodle como hora de sincronización. | Moodle la guarda al acabar, y se perderían las fechas alcanzadas mientras se ejecuta. |
