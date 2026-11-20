# Sidebar "Connect channels" label — shorten ru and uk so it fits

**Branch:** `fp-sidebar-label` (from `firstpost/redesign-fp-p1-tokens`)
**Scope:** copy only. Two lang strings and one row in the single-line copy fixture. No
component, layout or CSS change — the rule is "shorten the copy, never truncate or widen"
(AGENTS.md, "Translated copy must fit its UI slot").
**Trigger:** in the 240px sidebar the label is cut off with "…" in Russian and Ukrainian.

## Why this is persisted here

This repo is not roadmap-as-data shaped: there is no `tasks/` + `streams/` pair and no
`TODO.md` / `TODO_de.md`, now or in the git history. The shape it does have for plan and
task documents is `docs/superpowers/plans/<YYYY-MM-DD>-<slug>.md`, force-added past the
`/docs/` ignore (the tracked plans are added the same way). The order is therefore
persisted here, and this file is the source of truth for its acceptance criteria (clause A).

## The slot, measured

`sidebar.connect_channels` is rendered by `resources/js/components/NavChannels.vue` inside
`SidebarGroupLabel` (`text-xs font-medium`, i.e. 12px / 500 / 16px line-height, font stack
`--font-sans`: Be Vietnam Pro, then Inter, then the system stack):

| Part | Value |
| --- | --- |
| Sidebar width (`SIDEBAR_WIDTH`, `components/ui/sidebar/utils.ts`) | 15rem = 240px |
| `SidebarGroup` `px-4` | −32px |
| `SidebarGroupLabel` `pl-2` | −8px |
| `SidebarGroupLabel` `pe-21` (reserved for the three 24px actions + 2 gaps = 80px) | −84px |
| **Available label width** | **116px** |

Measured in chromium-headless-shell (build 1248) on a page carrying the app's own Google
Fonts link and the label's exact computed style, `document.fonts.ready` awaited; the width
is the text's `Range` rect. The app's font stack resolves Cyrillic through the fallback
(Be Vietnam Pro ships no Cyrillic subset).

## Measurement ledger

Current strings, at 12px/500, 116px slot:

| Locale | String | Chars | Width (px) | Margin (px) | Fits |
| --- | --- | --- | --- | --- | --- |
| ar | ربط القنوات | 11 | 45.83 | +70.17 | yes |
| de | Kanäle verbinden | 16 | 102.55 | +13.45 | yes |
| el | Σύνδεση καναλιών | 16 | 106.69 | +9.31 | yes |
| en | Connect channels | 16 | 106.36 | +9.64 | yes |
| es | Conectar canales | 16 | 105.53 | +10.47 | yes |
| fr | Ajouter des canaux | 18 | 114.44 | +1.56 | yes |
| id | Hubungkan channel | 17 | 115.41 | +0.59 | yes |
| it | Collega canali | 14 | 85.13 | +30.87 | yes |
| ja | チャンネルを接続 | 8 | 96.52 | +19.48 | yes |
| ko | 채널 연결 | 5 | 44.28 | +71.72 | yes |
| nl | Kanalen koppelen | 16 | 104.72 | +11.28 | yes |
| pl | Połącz kanały | 13 | 82.25 | +33.75 | yes |
| pt-BR | Conectar canais | 15 | 98.39 | +17.61 | yes |
| ru | Подключить каналы | 17 | 121.25 | −5.25 | **no — ellipsis** |
| tr | Kanal bağla | 11 | 70.16 | +45.84 | yes |
| uk | Підключити канали | 17 | 116.47 | −0.47 | **no — overflows** |
| zh | 连接频道 | 4 | 49.02 | +66.98 | yes |

After the change:

| Locale | String | Chars | Width (px) | Margin (px) |
| --- | --- | --- | --- | --- |
| ru | Добавить каналы | 15 | 104.28 | +11.72 |
| uk | Додати канали | 13 | 89.41 | +26.59 |

## Decision

- **Shorten exactly the two locales that do not fit**, ru and uk, to the natural "add
  channels" phrasing (`Добавить каналы`, `Додати канали`). It keeps each locale's own word
  for channels, matches what fr already says ("Ajouter des canaux"), and stays an action
  the empty-channels sidebar offers. Rejected: dropping the noun ("Подключить") — it loses
  the object the group label names; widening `pe-21` or the sidebar — forbidden by the
  slot rule; shrinking the font — a design change outside this order.
- **fr (114.44px) and id (115.41px) stay as they are.** They fit the 116px slot today, and
  this order is scoped to the locales that do not. The residual 1.56px / 0.59px margins are
  recorded above so a later review can decide on them with numbers.
- **Budget = 18 characters**, the length of the longest translation after the change
  (fr, "Ajouter des canaux"), which fits the measured slot at 114.44px.

## Acceptance criteria

- [x] AC1 `lang/ru/sidebar.php` `sidebar.connect_channels` is `Добавить каналы`.
- [x] AC2 `lang/uk/sidebar.php` `sidebar.connect_channels` is `Додати канали`.
- [x] AC3 Every locale's label fits the measured 116px slot without ellipsis (see ledger).
- [x] AC4 `tests/fixtures/single-line-copy.php` carries `sidebar.connect_channels` => 18.
- [x] AC5 `tests/Feature/SingleLineCopyTest.php` and the localization parity test pass.

## Evidence

- AC1: `lang/ru/sidebar.php:33` — `'connect_channels' => 'Добавить каналы',` (READ).
- AC2: `lang/uk/sidebar.php:33` — `'connect_channels' => 'Додати канали',` (READ).
- AC3: re-measured every locale against a long sentinel in the same headless page, so the
  slot is measured, not assumed: available 116.00px, label box 208.00px, padding 8px/84px.
  All 17 locales fit; the smallest margin is id at +0.59px, then fr at +1.56px and ru at
  +11.72px (ledger above) (RUN).
- AC4: `tests/fixtures/single-line-copy.php:233` — `'sidebar.connect_channels' => 18,`,
  the character length of the longest translation that remains (fr, 18 chars, 114.44px) (READ).
- AC5: `vendor/bin/pest --compact tests/Feature/SingleLineCopyTest.php
  tests/Feature/LocalizationParityTest.php` → `Tests: 83 passed (6212 assertions)` (RUN).
- Pint: `vendor/bin/pint --dirty --format agent` → `{"tool":"pint","result":"passed"}` (RUN).
