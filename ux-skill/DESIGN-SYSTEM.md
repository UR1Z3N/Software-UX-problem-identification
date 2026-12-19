# Design System

The visual language is a neutral file-management interface with restrained blue actions and a teal accent for the research task hint. It is an independent prototype and does not claim official Google branding or affiliation.

## Tokens

| Token | Value | Use |
|---|---|---|
| `--ink` | `#202124` | Primary text |
| `--muted` | `#5f6368` | Secondary labels |
| `--line` | `#e4e7eb` | Dividers and borders |
| `--surface` | `#ffffff` | Cards, dialogs, header |
| `--canvas` | `#f8fafd` | Page background |
| `--blue` | `#1a73e8` | Primary action/focus |
| `--blue-soft` | `#e8f0fe` | Selected navigation and controls |
| `--teal` | `#16877e` | Research instruction and confirmation |

## Typography

- Body: `DM Sans`, with system sans-serif fallbacks.
- Headings: `Manrope`, with system sans-serif fallbacks.
- Long filenames: 11-13 px in the list, medium weight, line-height at least 1.4, and allowed to wrap.
- Metadata: 9.5-11.5 px; secondary to the filename but still readable.

Fonts use system fallbacks; no third-party font request is required.

## Components and states

- Search: rounded neutral surface; visible focus ring.
- File row: file type cue, full wrapping name, owner/date, size on wide screens, and an action to inspect details.
- Version confirmation: teal-tinted callout, not color-only; includes readable text.
- Dialog: modal detail view with clear return and primary open action.
- Selected filters/views: blue-tinted background plus `aria-pressed` state.
- Empty results: explicit message and reset action.

## Responsive layout

- Desktop: persistent side navigation and wide list layout.
- Narrow viewport: compact icon navigation, filenames keep wrapping, modal width adapts to viewport.
- At smaller widths, hide non-essential size column rather than clipping the filename.

## Accessibility

- Use native buttons, inputs, select, and dialog semantics.
- Keep keyboard focus visible, labels explicit, and meaningful information available as text.
- Respect `prefers-reduced-motion`.
