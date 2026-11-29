# Manual accessibility acceptance

Start the local gallery from the source checkout.

```sh
composer install
npm run contracts
php -S 127.0.0.1:8128 -t examples/gallery/public examples/gallery/public/index.php
```

## Safari

- In [Forms](http://127.0.0.1:8128/?demo=forms), choose Daily in Frequency and
  reset the form. Expect Weekly. Open Date, verify the selected day and close
  the calendar with Escape. Clear Frequency and submit. Expect a linked error.
- In [Compositions](http://127.0.0.1:8128/?demo=compositions), open Confirm update.
  Cycle through its controls with Tab or Option+Tab, depending on Safari's
  keyboard preference. Focus stays within the dialog while it is open. Escape
  closes it and restores focus to the trigger.
- In the [native fallback](http://127.0.0.1:8128/?demo=fallback&runtime=off),
  submit an empty form, then select Daily and submit again. Native validation
  blocks the empty form. The successful form shows Daily. Repeat with
  JavaScript disabled in a test profile, and at 320 CSS pixels and 200% text.

## VoiceOver in Safari

Use the rotor in [Forms](http://127.0.0.1:8128/?demo=forms). Verify that Frequency,
Date and Dates announce their names, state and value. Clear and submit Frequency
and confirm the associated error. In the calendar, verify the month, day and
selection announcements. Open the dialog in
[Compositions](http://127.0.0.1:8128/?demo=compositions). Expect its title,
description and actions, with the background excluded from modal navigation.

## NVDA and Windows Contrast

Run the gallery on Windows. Use Speech Viewer in Firefox or Chromium to verify
Frequency and its validation message. In
[DataTable](http://127.0.0.1:8128/?case=data-table%2Finteractive&frame=1), move
through the cells with Ctrl+Alt+arrow and verify column headers and the sort
state. Enable a Windows Contrast theme and confirm visible focus, required
validation and dialog actions in the native fallback and compositions.

Playwright WebKit, automated axe scans and simulated forced colors complement
these checks. They do not establish native screen-reader or Windows Contrast
behavior, or full WCAG 2.2 AA conformance.
