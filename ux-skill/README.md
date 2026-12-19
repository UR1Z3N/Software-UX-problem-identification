# Project PRD + UX Skill

This folder is the PRD-plus-UX-specification view of the same local prototype in the parent directory. It adds explicit acceptance criteria, project-specific agent guidance, design-system rules, interaction behavior, and UX requirements so implementation and review can follow the same evidence-based intent.

## Project

- Application code: [parent project](../README.md)
- Product requirements: [PRD](../README.md)
- Changelog: [Changelog](../CHANGELOG.md)
- Local prototype URL: `http://localhost/UI%20Fix%20for%20G-Drive/` (only on the developer's machine; not a deployed public website)
- Research basis: [secondary research and limitations](../research/user-research.md)
- Worksheet 11-14 drafts: [Crazy 8](../docs/worksheet-11-crazy-8-sketch.md), [prototype](../docs/worksheet-12-wireframe-prototype.md), [usability plan](../docs/worksheet-13-usability-test.md), [case study](../docs/worksheet-14-case-study.md)

## Comparison: PRD-only vs PRD + UX Skill

This is a documentation/process comparison, not a controlled comparison of two separately built products.

| Dimension | PRD-only view | PRD + UX Skill view |
|---|---|---|
| Product goal and scope | Defined in the PRD. | Same goal, with explicit UX constraints and acceptance checks. |
| File list and preview behavior | Described at a feature level. | Defined as keyboard-accessible, context-preserving interactions in `INTERACTION-SPEC.md`. |
| Visual consistency | Left to implementation judgement. | Token, spacing, typography, and responsive rules are in `DESIGN-SYSTEM.md`. |
| Validation | Requirements include candidate metrics. | Acceptance criteria state what can be checked now and which claims require human testing. |
| AI/agent collaboration | PRD provides product context. | `AGENTS.md` adds guardrails against invented research, unapproved API access, and scope drift. |
| Evidence and confidence | Not separated systematically. | `UX-SPEC.md` distinguishes source evidence, prototype behavior, and pending participant outcomes. |

No performance improvement is claimed from adding these documents. A valid comparison would require implementing and evaluating both variants with the same tasks and participants.

## Specifications

- [Acceptance criteria](./ACCEPTANCE-CRITERIA.md)
- [Agent guidance](./AGENTS.md)
- [Design system](./DESIGN-SYSTEM.md)
- [Interaction specification](./INTERACTION-SPEC.md)
- [UX specification](./UX-SPEC.md)
