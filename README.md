# PRD - Drive File Finder UX Prototype

**Product:** Local UX concept for Google Drive Android file discovery
**Author:** Imaduddin Abdul Hasib (A-23-356)
**Version:** 0.1.0
**Status:** Functional local prototype; user testing and public deployment are pending

## Executive summary

This project explores how to help a student distinguish long, similar filenames in a portrait file list. The local prototype wraps filenames, supports search and filters, and shows a full-name detail preview before a simulated document open. It is an independent UX concept and is not affiliated with or integrated into Google Drive.

## Problem

In the supplied UX requirements, Nara may not see the suffix or revision marker when a long filename is truncated. Several files with the same prefix can therefore be hard to tell apart, leading to repeated open/return checks.

The problem framing is based on the provided Worksheet 8, the Nara persona and journey from Worksheets 6-7, and small-scale desk research of two relevant public discussions. Public posts are qualitative reports, not a representative survey or test of this prototype.

## Target user and context

- **Proto-persona:** Nara, a student who stores and searches multiple versions of class documents.
- **Context:** Google Drive on Android in portrait orientation; target filename has a shared prefix with sibling versions.
- **Important caveat:** Nara is a scenario/persona, not a real participant or a direct quote.

## Goals and success measures

1. Help users recognize the requested version from the list without opening multiple candidates.
2. Make the distinguishing suffix/revision marker visible or quickly inspectable.
3. Keep the search context when a user checks a candidate and returns.
4. Preserve comfortable scanning when filenames are shown more completely.

Measures for a future usability session: correct target selection, number of candidates opened, task time, backtracks/context loss, confidence rating, and explanation for the selected file. Worksheet 8's initial target is 4 of 5 participants finding a similar-name target without opening more than one candidate. This is a target, not a result.

## Scope

### In scope

- Responsive file-list simulation with long, similar sample names.
- Search by filename, file-type filter, name/date sorting, list/grid display.
- Detail dialog with full name, version marker, owner, modified date, size, and folder.
- Simulated document preview and return path that preserves the active search.
- UX research provenance, worksheet drafts, test protocol, and prototype screenshots.

### Out of scope

- Google Drive OAuth, API access, real accounts, file uploads, or real file content.
- Production-grade authentication, cloud deployment, collaboration, or persistent user data.
- Claims that the design has passed user testing or improves real Drive performance.

## Functional requirements

| ID | Priority | Requirement |
|---|---|---|
| UXR-01 | P1 | The user can recognize the intended document from the file list. |
| UXR-02 | P1 | The distinguishing name suffix/version is visible or can be checked before opening. |
| UXR-03 | P1 | The user can confirm the candidate and its context before proceeding. |
| UXR-04 | P2 | The user can return to the same search results and continue. |
| UXR-05 | P2 | The user can scan longer names comfortably using an alternative layout. |

## Proposed solution

Show complete sample filenames on multiple lines. Let the user search/filter a folder and inspect a candidate in a detail overlay before opening it. Keep the results behind the overlay so returning does not restart the search. List/grid controls expose a density/layout trade-off; their comparative usability is unverified.

## Prototype and technical notes

- PHP renders a local sample list; browser-side JavaScript provides search, sort, filter, view switching, and preview interactions.
- CSS is responsive and uses local system-font fallbacks; no third-party runtime dependency.
- `database/schema.sql` is a reference MySQL schema/seed file only. The current prototype uses an in-memory PHP array and does not connect to a database.
- No Google credentials, account access, or real file contents are used.

## Run locally

From this directory:

```powershell
php -S 127.0.0.1:8080
```

Open `http://127.0.0.1:8080/`.

With Laragon's document root, the local URL is `http://localhost/UI%20Fix%20for%20G-Drive/`. It only works on this computer; no public website has been deployed.

## Evidence and status

- [Desk research and citations](research/user-research.md)
- [Worksheet 11 - Crazy 8 and sketch](docs/worksheet-11-crazy-8-sketch.md)
- [Worksheet 12 - wireframe and prototype](docs/worksheet-12-wireframe-prototype.md)
- [Worksheet 13 - usability test protocol](docs/worksheet-13-usability-test.md)
- [Worksheet 14 - case study draft](docs/worksheet-14-case-study.md)
- [Worksheet 13 submission links](docs/worksheet-13-submission-links.md)
- [UX testing package/status](testing/README.md)
- [PRD + UX Skill documentation](ux-skill/README.md)
- Screenshots: [`evidence/`](evidence/)

The desktop screenshots show this simulated prototype; the source screenshots document public posts. The responsive layout was checked at a 390 CSS-pixel viewport. No participant usability sessions have been conducted. Complete Worksheet 13 with real users before describing test findings or making evidence-based iterations in Worksheet 14.
