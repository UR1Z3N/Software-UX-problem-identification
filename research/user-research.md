# Desk research: long filenames in Google Drive

**Project:** Google Drive Android, portrait file-list readability
**Prepared:** 2026-12-19
**Method:** qualitative review of public online user reports plus review of the supplied UX report
**Status:** exploratory secondary research; not a survey, interview, or usability test

## Research question

How do users describe the difficulty of identifying similar Google Drive files when the visible filename is truncated, and what information or workarounds do they request?

## Sources reviewed

| Code | Source | Relevant evidence | How it is used |
|---|---|---|---|
| D1 | Steven Stromer, "Long file names are unreadable in Drive's mobile app", Google Drive Help Community, 26 Mar 2025. [Open discussion](https://support.google.com/drive/thread/333875889/long-file-names-are-unreadable-in-drive-s-mobile-app?hl=en) | The author reports that long names are cut off in the Android app and that the full name is difficult to see without opening a file. The post suggests wrapping the filename or giving it more width. | Direct, relevant report and a user-proposed design direction. It is one person's public post, not a representative sample. |
| D2 | "Google Drive Android: impossible to view full file name", r/google, Reddit, post shown as about five years old when reviewed. [Open thread](https://www.reddit.com/r/google/comments/tor6hi/google_drive_android_impossible_to_view_full_file/) | The post title concerns seeing the full filename; commenters discuss multiline names, scrolling, and the effort of checking filenames. The original account is deleted. | Corroborating public discussion. Comment context varies; it is not treated as independent participants or prevalence data. |

Screenshots of the pages as reviewed are in [`../evidence/source-google-help-community.png`](../evidence/source-google-help-community.png) and [`../evidence/source-reddit.png`](../evidence/source-reddit.png). The captures document the visible source pages, not participant recruitment, consent, or a usability session.

## Synthesis

1. The end of a long filename can contain the version marker needed to distinguish otherwise similar files.
2. A user may need to open a candidate or use another view to verify its complete name, adding steps and memory demands.
3. One source explicitly proposes line wrapping or allocating more width to the filename. The Reddit thread also contains discussion of multiline display and related workarounds.
4. More filename information can make rows taller and reduce the number of files visible at once. Density therefore remains a design trade-off to test.

## Design implications

- Show filenames across multiple lines in the default list.
- Keep the suffix/version marker visible when a name still cannot fit.
- Provide a detail preview with the complete name before opening a file.
- Preserve the search and list context when the user returns from a preview.
- Evaluate comfortable and dense list layouts instead of assuming one density works for everyone.

## Limits and ethics

- Two public threads are a small, self-selected convenience sample. They cannot establish how common the problem is or represent all Drive users.
- Public comments are authored in different contexts; do not combine every commenter into a participant count.
- No demographic details are inferred from account names. The Reddit post author is deleted.
- This desk research does not test the current prototype. Worksheet 13 still requires at least three eligible people to try the prototype and their observed outcomes to be recorded.
- A prior project report also discussed a Reddit thread about sharing permissions. That thread is not evidence for filename truncation and is excluded from this synthesis.

## Capture notes

The source screenshots were captured from the public Google Help Community and Reddit pages on 2026-12-19. Prototype screenshots are separately identified in [`../evidence/`](../evidence/).
