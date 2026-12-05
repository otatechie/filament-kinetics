# Components

How Kinetics styles each part of Filament. Sizes are at the default text size.

## Layout

| Part | Style |
|---|---|
| Canvas | The page colour, behind the sidebar and panel |
| Content panel | One shade lighter, 12px corners, no outline, 8px from the window edges. On phones and tablets it runs edge to edge, with square corners |
| Menu button (phones and tablets) | 18px and muted, on the page title's edge, in a strip the colour of the panel |
| Page header | A slim band at the top of the panel: 15px title, buttons on the right, one line underneath |
| Sidebar | On the canvas, no divider. Items are 32px, with 16px icons. Groups are 12px apart, under 24px headings, and always open: no collapse arrows |
| Active menu item | Primary colour and semibold, no background |
| Collapsed sidebar | One centred column of icons, 40px targets |
| Notifications button | At the foot of the sidebar, styled like a menu item, with the unread count as a badge |
| Top bar (when turned on) | On the canvas, no divider. Icon buttons are 36px and muted, with 18px icons. Badges are ringed in the canvas colour, and the last button leaves room for its badge at the window's edge |
| Account menu | At the foot of the sidebar: 24px avatar centred on the menu's icons, name in line with the menu's labels, 200px menu, a small segmented theme switcher |

## Buttons

| Kind | Style |
|---|---|
| Primary | Solid primary (700 shade), white text, fully rounded |
| Success, warning, info and your own colours | Solid, like primary: the 700 shade with white text |
| Secondary | Outlined, on the background colour |
| Destructive | A red tint with dark red text (700 in light mode, 300 in dark) |
| Outlined (`->outlined()`) | A 1px border in the button's colour, and a faint tint on hover |
| Disabled | Grey and flat whatever the colour, with a not-allowed cursor |
| In a dropdown | A text link in the primary colour |
| Text links | Underlined 4px below the text: a faint 1px line at rest, and full colour at 2px when pointed at or focused. Row actions in tables are underlined only when pointed at or focused |
| Sizes | xs 32px, sm 36px, md 40px, lg 44px, xl 48px. In the page header, md is 32px |

Every button scales to 0.97 while pressed.

## Forms

| Part | Style |
|---|---|
| Text inputs and selects | 40px, 8px corners, a 1px border. On focus, a primary border and a soft 3px ring |
| Invalid field | Red border and ring, with a small red message below |
| Labels | 12px, medium weight, above the field. Required fields get a red `*` |
| Help text | 12px, muted |
| Placeholder | Muted, at half strength |
| Checkboxes and radios | An outline when unchecked, solid primary when checked |
| Toggles | A compact 32×18 switch |
| Labels beside a checkbox or toggle | 14px body text, level with the control |
| Infolist labels | 12px, medium weight, muted. Beside their value (`->inlineLabel()`), on the value's baseline |
| Descriptions under a switch or toggle buttons | 12px, a step below the label |
| Toggle buttons in a row | A segmented control, like tabs on their own: a muted track, the chosen option raised. In dark mode it's lifted, not sunken. On phones, up to four options fill the width, and on touch screens each is 40px tall. Grouped ones (`->grouped()`) keep Filament's joined buttons |
| Date picker | 6px rounded days. The selected day is solid primary, and today is in the primary colour |
| Select menus | Compact options, a grey hover, the selected option in the primary colour |

## Tables

| Part | Style |
|---|---|
| Container | No card, background or lines |
| Header row | Medium-weight headings in the muted colour, a step quieter than the data. The sorted column's heading is in the full text colour |
| Rows | 10px above and below the content. Hover gives a rounded tint |
| Edges | Headings, cells, toolbar and pagination share one 12px edge |
| References and codes | The interface font with even-width figures, muted |
| Icon columns | 18px |
| Sort arrows | 14px, muted. The sorted column's is in the full text colour |
| Toolbar | A 36px search box. The filter count only shows while filters are on |
| Wide tables | A soft shadow on each side that has more to scroll to, since macOS hides scrollbars. It disappears when you reach that end |
| Row actions | Muted text and icon on every row, with no underline, so the row's data is what reads. Each takes its own colour and an underline when pointed at or focused: the primary colour for Edit, red for Delete. On phones, just the icon, with the word kept for screen readers |
| Filters | "Reset" is muted until pointed at, not red: resetting filters loses nothing |
| Pagination | The count on the left, small and muted. On the right, a borderless per-page select and page numbers as quiet buttons, with the current page in the primary colour |

## Tabs

| Kind | Style |
|---|---|
| On their own | A segmented control: a muted track with the active tab raised, and lifted in dark mode |
| Inside a card | Text tabs with a primary underline on the active tab |

## Overlays

| Part | Style |
|---|---|
| Modals | 12px corners and a hairline, sized to their form. Slide-overs stay square against the screen edge |
| Dropdowns | 8px corners, a soft shadow, faint dividers between sections, 16px icons |
| Notifications | Bottom-right, clear of the header's buttons. The card colour, a medium-weight title and muted body text |
| Notifications panel | A plain list, no boxes. Unread items have a neutral dot and a semibold title; read items are quieter. Title, then message, then the time. Dismiss buttons show on hover or focus, and stay visible on touch screens. The header has no count or divider, and "Clear" is grey until hovered, then red |
| Tooltips | Inverted (dark on light, light on dark), 11px, 4px corners, no shadow |

## Other

| Part | Style |
|---|---|
| Badges | Fully rounded, coloured text on a tint of the same colour. In light mode the tint is the 100 shade and the text the 800, at least 6.3:1. Sizes: xs 16px, sm 18px, md 20px (the default), lg 24px |
| Stats widgets | Large semibold figures with even-width digits, muted labels |
| Empty states | A small icon in a muted circle, a 15px heading, muted description |
| Sign-in page | No card: a 360px column on the canvas. An optional footer is styled if you add one; see [Customising](customising.md#a-footer-on-the-sign-in-page) |
