# Worksheet 12 - Wireframe and Prototype

**Prototype:** [Local PHP project](../README.md)
**Run locally:** `php -S 127.0.0.1:8080` from this folder, then open `http://127.0.0.1:8080/`.

The current prototype is a responsive front-end with simulated file records. It does not connect to Google Drive or use real user files.

## Five connected screens/states

| Screen | Purpose | Main content and interaction |
|---|---|---|
| 1. Folder list | Scan similar filenames in a folder. | Breadcrumb, filename rows, file type and date, list/grid toggle, sort and type filters. Names wrap over multiple lines. |
| 2. Search results | Narrow the candidate list without leaving the folder. | Search matches file name; filter by PDF, document, or other. Empty search state offers reset. |
| 3. File detail | Confirm candidate identity before opening. | Full name, detected version marker, modified date, size, and location. "Kembali ke daftar" preserves the current search/filter. |
| 4. Document preview | Continue after confirming the candidate. | Simulated document destination and "Kembali ke detail file" or "Kembali ke hasil pencarian". No real document content is loaded. |
| 5. Empty state | Explain a search with no matching files. | Clear status, concise recovery guidance, and reset action. |

## Primary flow

```text
Folder list -> search/filter -> inspect full-name detail -> open simulated file
     ^                                                  |
     +---------------- return to results ---------------+
```

## Relationship to UX requirements

- UXR-01/02: wrapped complete names and visible suffixes help compare candidates.
- UXR-03: the preview shows identity and metadata before the open action.
- UXR-04: returning from preview retains the current list and search.
- UXR-05: list/grid modes are alternative scanning layouts; their usability still needs testing.

## Prototype evidence

- [Desktop folder list](../evidence/prototype-list-desktop.png)
- [Desktop full-name detail](../evidence/prototype-detail-desktop.png)

The responsive layout was also checked at a 390 CSS-pixel viewport; the page content stayed within the viewport.

All filenames, owners, dates, and sizes in these screens are illustrative data.
