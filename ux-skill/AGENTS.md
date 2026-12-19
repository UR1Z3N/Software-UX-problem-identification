# Project Guidance for Coding Agents

- Treat this as a local UX prototype, not an official Google product or a Google Drive integration.
- Keep sample filenames and metadata synthetic; do not read, upload, or request access to the user's Drive account.
- Trace changes to UXR-01 through UXR-05 and preserve search context when returning from detail or preview.
- Do not invent participant recruitment, observations, quotations, test scores, survey responses, or evidence. Mark unperformed testing as pending.
- Keep public-source statements paraphrased, linked, and clearly distinguished from direct prototype observations.
- Follow `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, and `UX-SPEC.md`; keep keyboard and mobile behavior intact.
- Prefer small PHP/CSS/JavaScript changes using the current no-dependency setup.
- Run `php -l index.php` and `node --check assets/app.js` after relevant changes, then verify the affected flow in the local browser.
- Do not claim that a local-only URL is publicly accessible or that mock data represents real Drive contents.
