---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

Exposición: alta, media o baja. Arquitectura: sí cuando el riesgo puede cambiar la estructura del plugin.

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | Un módulo deja de usar la capacidad para actuar fuera de sus fechas. | alta | sí | Los escenarios Behat publican y envían como estudiante. | participateOutsideDates |
| R-002 | Moodle cambia cómo pinta el foro sus avisos, que se ocultan por su texto. | media | no | Un único script con los selectores (`amd/src/hide_notice.js`). | openOwnDates |
| R-003 | Cambian las páginas de excepciones de tarea y lección, y los manejadores que repiten sus pasos quedan atrás. | media | no | Pruebas de cada manejador en las versiones admitidas. | createOverrideBatch, updateOverrideBatch |
| R-004 | Las dos líneas dejan de comportarse igual. | media | no | Las dos líneas tienen las mismas pruebas. | openOwnDates |
| R-005 | El cron no se ejecuta. | media | no | El usuario se comprueba en cada visita y envío. | applyReachedDates, participateOutsideDates |
