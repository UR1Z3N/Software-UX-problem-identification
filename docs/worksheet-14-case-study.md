# Worksheet 14 - Iterate and UX Case Study

**Status: Draft pending real usability testing.** Worksheet 13 sessions have not been conducted, so the changes below are design hypotheses based on Worksheet 8 and secondary research, not a response to participant findings.

## Background and problem

Nara's scenario is to find and open the correct version of a class document in Google Drive on an Android phone in portrait orientation. Several filenames share a long prefix, while a revision marker or suffix distinguishes the requested version. If that suffix is not visible in the list, Nara may need to open candidates and return to the folder.

## Target user and evidence

Nara is a proto-persona from Worksheet 6, not an interviewed individual. Worksheet 7 maps the hypothetical journey from opening Drive to comparing versions and continuing the task. Two public discussions, one in Google Drive Help Community and one in r/google on Reddit, support the problem qualitatively; see [`../research/user-research.md`](../research/user-research.md) for source links, capture notes, and limitations.

The sources are a small self-selected sample. No demographic or population-level claim is made.

## Needs and journey

- UXR-01/02: identify the correct file and see its distinguishing version suffix.
- UXR-03: feel confident before opening or editing.
- UXR-04: return to the list and continue without restarting.
- UXR-05: scan many files without an excessively dense list.

The highest-friction journey stage is comparing candidates with similar prefixes. The solution therefore exposes more of the filename in the list and makes the full name available in a detail view.

## Information architecture and flow

```text
Drive
+-- Folder list
|   +-- Search / type filter / sort / list-grid view
|   +-- File detail (full name, version, date, location)
|       +-- Simulated document preview
+-- Empty search state
```

```text
Open folder -> compare readable names -> inspect details if uncertain
-> open chosen file -> return to preserved results when needed
```

## Alternatives and design choice

Worksheet 11 generated eight alternatives. The prototype implements wrapped filenames plus a full-name detail preview. These choices directly address the missing suffix and confirmation need; a long-press action, separate version chips, suffix-preserving middle ellipsis, and density preference remain alternatives for later evaluation.

## Before and after

| Before (reported/observed problem) | After (prototype proposal) |
|---|---|
| A portrait row may truncate a long filename, hiding the marker needed to tell versions apart. A user report says opening each file may be needed to see the full name. | The prototype wraps the complete sample filename, allows searching/filtering, and shows a full-name detail preview with version/date/location before opening. |
| Returning from a wrong candidate may interrupt the search. | The preview is an overlay; closing it leaves the current results in place. |

The "before" is a problem description and prior report, not a newly captured official Google UI screenshot. "After" screenshots show a local simulated prototype, not a production Drive change.

## Prototype and interaction evidence

- [Desktop list](../evidence/prototype-list-desktop.png)
- [Detail preview](../evidence/prototype-detail-desktop.png)
- [Worksheet 12 screen map](./worksheet-12-wireframe-prototype.md)

## Usability-test findings and iteration

**Pending:** No prototype usability sessions are currently recorded. Do not infer completion, time, errors, participant sentiment, or success from the public source posts or automated browser checks.

After Worksheet 13:

1. Prioritize observed blockers by frequency, impact, and persistence.
2. Compare outcomes against UXR-01 to UXR-05 and the predeclared task criteria.
3. Amend the prototype only where the observations justify it.
4. Capture before/after prototype states and document the reason for each change.

## Reflection and next step

The central design tension is the trade-off between filename completeness and list density. This prototype makes completeness the default and offers list/grid layouts, but neither approach is established as better without user testing. Next step: run the Worksheet 13 protocol with eligible participants, record consented/anonymized evidence, and revise this case study with actual findings.
