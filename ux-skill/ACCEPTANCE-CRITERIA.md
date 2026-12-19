# Acceptance Criteria

These criteria cover the local prototype's observable behavior. They do not imply usability-test success or production integration.

## File discovery

- [ ] A user can search sample filenames case-insensitively and see matching rows update.
- [ ] A user can filter PDF, document, and other file types; reset restores all rows.
- [ ] A user can switch between list and grid layouts without losing the active query.
- [ ] A user can sort by name or modified date.
- [ ] Long filenames remain readable by wrapping instead of clipping the distinguishing suffix.

## Candidate confirmation

- [ ] Activating a file opens a detail dialog with its full filename, type, version marker when present, owner label, modified date, size, and folder location.
- [ ] The user can distinguish `Revisi-01`, `Revisi-02`, and `Final` sample names in the detail view.
- [ ] Returning from details or the simulated document preview preserves the search/filter and the list position.
- [ ] No real Drive account, file content, or API is accessed.

## Accessibility and responsive layout

- [ ] Search, filter, sort, view, dialog, and recovery actions are operable by keyboard.
- [ ] Controls expose an accessible label and selected/pressed state where applicable.
- [ ] Focus indicators are visible; the modal can be closed using its close control or Escape.
- [ ] At narrow mobile widths, filename and dialog content wrap without horizontal page overflow.
- [ ] Reduced-motion preference is respected.

## Validation status

- PHP syntax and JavaScript syntax have been checked.
- Local server response and the target detail dialog have been verified in a browser.
- Human usability acceptance criteria (for example, 4 of 5 people finding the target without opening multiple candidates) remain pending Worksheet 13 sessions.
