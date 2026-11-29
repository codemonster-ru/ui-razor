<form method="post" action="/?demo=forms" class="gallery-form">
  <cm-stack>
    <cm-field control-id="native-frequency" label="Frequency" required>
      <select id="native-frequency" name="choice" required>
        <option value="">Choose frequency</option>
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
      </select>
    </cm-field>
    <cm-field control-id="native-date" label="Date">
      <input id="native-date" name="date" type="date">
    </cm-field>
    <cm-button type="submit">Save</cm-button>
  </cm-stack>
</form>
