# Interaction Specification

## Search and results

- Search matches the complete sample filename, case-insensitively, as the user types.
- Search results remain in the current folder context.
- An empty result displays a recovery message and a reset action.
- Filters are mutually exclusive. Changing a filter does not clear the search term.

## List and grid

- The list view emphasizes readable names and metadata.
- The grid view uses cards and keeps complete names wrapped.
- Switching view mode preserves query and filter.
- Sorting by name is the default. Modified-date sort is newest-first.

## Detail and document preview

1. Activating a filename or its detail action opens the selected file's detail dialog.
2. The dialog displays the complete name before the user proceeds.
3. "Kembali ke daftar" closes the dialog and preserves list state.
4. "Buka file" opens a simulated document preview; it does not fetch document content.
5. "Kembali ke detail file" restores file details; "Kembali ke hasil pencarian" closes the overlay.
6. Escape and the close button dismiss the native modal dialog.

## Focus and keyboard

- Controls are native focusable elements and show a visible focus outline.
- Dialog close and return controls remain reachable by keyboard.
- Search remains focused after clearing/resetting its query.

## Error/empty behavior

- No matching files: show empty state, do not silently substitute unrelated files.
- Missing selected sample item: do not open a success-shaped placeholder.
- Prototype-only behavior is disclosed; all sample file content is simulated.
