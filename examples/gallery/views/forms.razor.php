<form method="post" action="/?demo=forms" class="gallery-form">
  <cm-stack>
    <cm-field control-id="choice" label="Frequency" :error="$error" required>
      <cm-select id="choice" name="choice" :value="$choice" :options="[['value' => 'daily', 'label' => 'Daily'], ['value' => 'weekly', 'label' => 'Weekly']]" :invalid="$error !== null" :aria-describedby="$error === null ? null : 'choice-error'" placeholder="Choose frequency" required clearable />
    </cm-field>
    <cm-field control-id="date" label="Date">
      <cm-date-picker id="date" name="date" :value="$date" min="2026-01-01" max="2026-12-31" clearable />
    </cm-field>
    <cm-field control-id="period" label="Dates">
      <cm-date-picker id="period" name="period[]" :value="['2026-08-13', '2026-08-20']" range clearable />
    </cm-field>
    <cm-date-picker id="locked-date" name="locked-date" aria-label="Locked date" value="2026-08-13" readonly />
    <cm-date-picker id="closed-date" name="closed-date" aria-label="Closed date" value="2026-08-13" disabled />
    <cm-select id="closed-choice" name="closed-choice" aria-label="Closed choice" :options="[['value' => 'weekly', 'label' => 'Weekly']]" value="weekly" disabled />
    <cm-inline><cm-button type="submit">Save</cm-button><cm-button type="reset" variant="ghost">Reset</cm-button><cm-link href="/?demo=fallback">Use the native form</cm-link></cm-inline>
  </cm-stack>
</form>
