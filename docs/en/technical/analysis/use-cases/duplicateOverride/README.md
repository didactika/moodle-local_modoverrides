---
id: UC-004
name: duplicateOverride
title: Copy an override to someone else
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Copy an override to someone else — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateOverride/README.md) | **Analysis** | [Design](../../../design/use-cases/duplicateOverride/README.md) | [Implementation](../../../implementation/use-cases/duplicateOverride/README.md) | [Tests](../../../implementation/use-cases/duplicateOverride/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/duplicateOverride/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DuplicateOverrideView | boundary | The page the actor uses. |
| OverrideController | control | Validates and saves the override, and applies it as `createOverride`. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The form throws `usersnone` or `groupsnone`. |
| A2 | `validate_data` returns the errors. |
| A3 | The view sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
