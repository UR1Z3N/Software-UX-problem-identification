# UX Specification

## Product problem

On a narrow portrait file list, long filenames may be shortened before a revision marker or suffix is visible. Similar prefixes make candidate recognition difficult and may prompt extra open/return checks.

## User and context

Nara is a proto-persona: a student with several versions of a class document, using Google Drive on Android in portrait orientation. Persona details are hypotheses, not a recruited participant profile.

## Requirements

| ID | Priority | Need | Prototype response |
|---|---|---|---|
| UXR-01 | P1 | Recognize the intended document from the list without guessing. | Full sample names wrap in the list; search/filter narrows candidates. |
| UXR-02 | P1 | See the name part that distinguishes versions. | The suffix remains in the full name and is repeated in detail. |
| UXR-03 | P1 | Feel confident before reading/editing. | Detail shows full name and contextual metadata before the simulated open action. |
| UXR-04 | P2 | Continue searching after checking a candidate. | Closing the overlay returns to the preserved results. |
| UXR-05 | P2 | Scan many files comfortably with more complete names. | List/grid modes offer two layouts; density benefit is unverified. |

## Success measures to test

- Correct target selection among files with similar prefixes.
- Candidate files opened before selection.
- Time, backtracks, and search-context loss.
- Confidence and explanation of the selected version.
- Comparison of list and grid scanning with short and long filenames.

Worksheet 8's initial 4-of-5 criterion is a proposed threshold. It is not a measured result.

## Evidence strength

- Public online reports: qualitative and self-selected; useful for problem framing, not prevalence.
- Current prototype: behavior verified by implementation and browser checks; no people have evaluated it yet.
- Pending: Worksheet 13 sessions, consented observation notes, actual findings, and evidence-based iteration.
