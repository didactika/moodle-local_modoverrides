---
id: UC-001
name: openOverrides
title: See the overrides of an activity
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 See the overrides of an activity — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openOverrides/README.md) | **Analysis** | [Design](../../../design/use-cases/openOverrides/README.md) | [Implementation](../../../implementation/use-cases/openOverrides/README.md) | [Tests](../../../implementation/use-cases/openOverrides/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openOverrides/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenOverridesView | boundary | The page the actor uses. |
| OverrideController | control | Reads and saves the overrides after checking who asks. |
| ActivityController | control | Knows which activities have overrides and their dates. |
| Activity | entity | A forum, workshop, quiz, assignment or lesson with its dates. |
| Override | entity | The dates of a user or a group in an activity. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `adapters::require_supported()` redirects. |
| A2 | `adapters::require_supported()` throws `activitynotsupported`. |
| A3 | The view receives a disabled button. |
| A4 | The query is limited to those groups (RN-009). |

## Collaboration

![Collaboration](./collaboration.svg)
