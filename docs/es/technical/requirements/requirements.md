---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Un profesor ve las excepciones de usuario y de grupo de un foro o un taller. | Debe | `classes/local/override_manager.php:617` | Responsable del producto | UC-001 |
| RF-002 | Un profesor da a un usuario o grupo otras fechas en un foro o un taller. | Debe | `classes/local/override_manager.php:359` | Responsable del producto | UC-002 |
| RF-003 | Un profesor cambia una excepción. | Debe | `classes/local/override_manager.php:630` | Responsable del producto | UC-003 |
| RF-004 | Un profesor copia una excepción a otro usuario o grupo. | Podría | `classes/form/edit_override_form.php:245` | Responsable del producto | UC-004 |
| RF-005 | Un profesor borra una excepción. | Debe | `classes/local/override_manager.php:451` | Responsable del producto | UC-005 |
| RF-006 | Un estudiante ve sus fechas en la actividad, el curso y el calendario. | Debe | `classes/local/hook_callbacks.php:43` | Responsable del producto | UC-006 |
| RF-007 | Un estudiante actúa fuera de las fechas de la actividad mientras las suyas lo permiten. | Debe | `classes/local/access_sync.php:84` | Responsable del producto | UC-007 |
| RF-008 | Otro sistema lee las excepciones de cinco tipos de actividad. | Debería | `db/services.php:28` | Responsable del producto | UC-008 |
| RF-009 | Otro sistema crea excepciones, todas o ninguna. | Debería | `db/services.php:36` | Responsable del producto | UC-009 |
| RF-010 | Otro sistema cambia algunos ajustes de excepciones. | Debería | `db/services.php:43` | Responsable del producto | UC-010 |
| RF-011 | Otro sistema borra excepciones. | Debería | `db/services.php:50` | Responsable del producto | UC-011 |
| RF-012 | Las ampliaciones empiezan y acaban al alcanzarse sus fechas. | Debe | `classes/task/sync_overrides.php:46` | Responsable del producto | UC-012 |
| RF-013 | Las ampliaciones siguen los cambios de grupos, actividad, fase y matrícula. | Debe | `db/hooks.php:27`, `db/events.php:27` | Responsable del producto | UC-013 |
| RF-014 | Las excepciones obsoletas se borran. | Debe | `classes/observer.php:139`, `classes/local/override_manager.php:497` | Responsable del producto | UC-014 |
| RF-015 | Los eventos de calendario de las excepciones se mantienen correctos. | Debería | `classes/local/calendar.php:135` | Responsable del producto | UC-015 |
| RF-016 | La copia y la restauración conservan las excepciones de foros y talleres. | Debería | `backup/moodle2/backup_local_modoverrides_plugin.class.php:38` | Responsable del producto | UC-016, UC-017 |
| RF-017 | Las excepciones de usuario se exportan y borran con las solicitudes de privacidad. | Debe | `classes/privacy/provider.php:88` | Responsable del producto | UC-018, UC-019 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibilidad | El plugin funciona en Moodle 4.5 a 5.2. | Pasan 10 trabajos de pruebas en Moodle 4.5 y 5.2, con PHP 8.1 a 8.4, en PostgreSQL y MariaDB. | Debe |
| RNF-002 | Rendimiento | La página del curso y la comprobación de un usuario cuestan lo mismo con cualquier número de excepciones. | 1 prueba automática sobre las consultas del curso (`tests/local/hook_callbacks_test.php:398`). | Debería |
| RNF-003 | Fiabilidad | Un error del plugin nunca bloquea a un usuario ni un cambio de grupos. | 2 pruebas automáticas. | Debe |
| RNF-004 | Privacidad | El plugin declara, exporta y borra los datos personales que guarda. | 2 tablas, roles y calendario declarados; las pruebas del proveedor pasan. | Debe |
| RNF-005 | Localización | Todos los textos de la interfaz están en inglés, español, francés, italiano y portugués. | 5 idiomas con 79 textos cada uno. | Debería |

## Reglas de negocio

Las reglas están en el [modelo de dominio](../domain/README.md); cada caso de uso repite las que aplica.
