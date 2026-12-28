---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

Excepciones de actividad es un plugin local de Moodle con tres capas:

- **Puntos de entrada**: tres páginas (`overrides.php`, `overrideedit.php`, `overridedelete.php`), cuatro funciones de servicio web, las funciones de `require_login` y de navegación, cuatro de ganchos, diez observadores de eventos, dos tareas programadas y una puntual, y las clases de copia, restauración y privacidad.
- **Servicios**: `override_manager` guarda las excepciones; `window` calcula las fechas de un usuario; `access_sync` da y quita el rol; `calendar` mantiene los eventos; un adaptador por módulo (`forum`, `workshop`) recoge lo propio de cada uno; las clases `override_handler` sirven a los servicios web para las cinco actividades.
- **Persistencia**: dos tablas, `local_modoverrides` y `local_modoverrides_date`, y las asignaciones de rol y los eventos de Moodle.

## Cómo se deciden las fechas efectivas

`window::resolve()` no devuelve nada cuando ninguna excepción afecta. Si no, para cada fecha del adaptador:

1. El valor de la excepción de usuario, si la fija.
2. Si no, de las excepciones de grupo: el inicio más temprano (uno sin fijar cuenta como la fecha de la actividad) o el fin más tardío entre las que lo fijan, donde 0 (sin fecha) gana.
3. Si no, la fecha de la actividad.

Después `access_sync` asigna el rol solo si el usuario está matriculado, no está exento y el adaptador dice que la actividad le bloquea ahora y sus fechas le dejan (`classes/local/access_sync.php:247`).

## Adaptadores por actividad

| Actividad | Fechas | Capacidad del rol | Cuándo corresponde el rol | Fechas mostradas |
| --- | --- | --- | --- | --- |
| `forum` | `allowpostingfrom`, `duedate`, `cutoffdate` | `mod/forum:canoverridecutoff` | La fecha límite del foro ha pasado y las fechas del usuario lo permiten. | Cabecera, curso, avisos. |
| `workshop` | `submissionstart`, `submissionend`, `assessmentstart`, `assessmentend` | `mod/workshop:ignoredeadlines` | Las fechas de la fase actual bloquean y las del usuario lo permiten. | Cabecera y curso; el plan de usuario mantiene las del taller. |

Un módulo nuevo se añade con una clase que extiende `adapter\base` y una entrada en `classes/local/adapters.php:35`.

## El rol y quién lo asigna

El rol **Fechas de la actividad ampliadas** (`modoverridesextended`) se crea al instalar y se revisa en cada actualización. No tiene ningún nivel de contexto donde asignarlo a mano y solo permite las dos capacidades anteriores (`classes/local/roles.php:44`). Solo `access_sync` lo asigna y lo quita, en el contexto de la actividad, con el componente `local_modoverrides` (`classes/local/access_sync.php:385`).

## Servicios web para cinco actividades

| Actividad | Manejador | Cómo guarda | Capacidad |
| --- | --- | --- | --- |
| `forum`, `workshop` | `plugin` | `override_manager` | `local/modoverrides:manageoverrides` |
| `quiz` | `quiz` | El gestor de excepciones del cuestionario. | `mod/quiz:manageoverrides` |
| `assign` | `assign` | Los pasos de la página de excepciones; orden y borrado con el gestor de excepciones de la tarea. | `mod/assign:manageoverrides` |
| `lesson` | `lesson` | Los pasos de la página de excepciones de la lección. | `mod/lesson:manageoverrides` |

## Clases de diseño

![Paquetes](./class-diagram.svg)

### Excepciones y adaptadores

![Clases de las excepciones y los adaptadores](./class-diagram-overrides.svg)

### Acceso y calendario

![Clases de acceso y calendario](./class-diagram-access.svg)

### Servicios web

![Clases de los servicios web](./class-diagram-services.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | [Ver las excepciones de una actividad](./use-cases/openOverrides/README.md) | [secuencia](./use-cases/openOverrides/sequence.svg) |
| UC-002 | [Añadir una excepción](./use-cases/createOverride/README.md) | [secuencia](./use-cases/createOverride/sequence.svg) |
| UC-003 | [Cambiar una excepción](./use-cases/editOverride/README.md) | [secuencia](./use-cases/editOverride/sequence.svg) |
| UC-004 | [Copiar una excepción a otro](./use-cases/duplicateOverride/README.md) | [secuencia](./use-cases/duplicateOverride/sequence.svg) |
| UC-005 | [Borrar una excepción](./use-cases/deleteOverride/README.md) | [secuencia](./use-cases/deleteOverride/sequence.svg) |
| UC-006 | [Ver mis fechas](./use-cases/openOwnDates/README.md) | [secuencia](./use-cases/openOwnDates/sequence.svg) |
| UC-007 | [Publicar o enviar fuera de las fechas de la actividad](./use-cases/participateOutsideDates/README.md) | [secuencia](./use-cases/participateOutsideDates/sequence.svg) |
| UC-008 | [Leer las excepciones de una actividad desde otro sistema](./use-cases/readOverrides/README.md) | [secuencia](./use-cases/readOverrides/sequence.svg) |
| UC-009 | [Crear excepciones desde otro sistema](./use-cases/createOverrideBatch/README.md) | [secuencia](./use-cases/createOverrideBatch/sequence.svg) |
| UC-010 | [Cambiar excepciones desde otro sistema](./use-cases/updateOverrideBatch/README.md) | [secuencia](./use-cases/updateOverrideBatch/sequence.svg) |
| UC-011 | [Borrar excepciones desde otro sistema](./use-cases/deleteOverrideBatch/README.md) | [secuencia](./use-cases/deleteOverrideBatch/sequence.svg) |
| UC-012 | [Aplicar las fechas que se alcanzan](./use-cases/applyReachedDates/README.md) | [secuencia](./use-cases/applyReachedDates/sequence.svg) |
| UC-013 | [Volver a aplicar las excepciones tras un cambio](./use-cases/reapplyOverrides/README.md) | [secuencia](./use-cases/reapplyOverrides/sequence.svg) |
| UC-014 | [Borrar las excepciones que ya no corresponden](./use-cases/deleteObsoleteOverrides/README.md) | [secuencia](./use-cases/deleteObsoleteOverrides/sequence.svg) |
| UC-015 | [Reparar los eventos de calendario de las excepciones](./use-cases/repairCalendarEvents/README.md) | [secuencia](./use-cases/repairCalendarEvents/sequence.svg) |
| UC-016 | [Incluir las excepciones de una actividad en una copia](./use-cases/backupOverrides/README.md) | [secuencia](./use-cases/backupOverrides/sequence.svg) |
| UC-017 | [Restaurar una actividad con sus excepciones](./use-cases/restoreOverrides/README.md) | [secuencia](./use-cases/restoreOverrides/sequence.svg) |
| UC-018 | [Exportar los datos de excepciones de una persona](./use-cases/exportOverrideData/README.md) | [secuencia](./use-cases/exportOverrideData/sequence.svg) |
| UC-019 | [Borrar los datos de excepciones de personas](./use-cases/deleteOverrideData/README.md) | [secuencia](./use-cases/deleteOverrideData/sequence.svg) |

## Configuración del proyecto

Véase [project-configuration.md](./project-configuration.md).
