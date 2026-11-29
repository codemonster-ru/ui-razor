<cm-stack>
  <cm-card element="article">
    <razor-slot name="header"><h2>Card regions</h2></razor-slot>
    <p>Card body</p>
    <razor-slot name="footer"><a href="/">Back to components</a></razor-slot>
  </cm-card>
  <cm-button data-gallery-dialog="confirm-dialog">Confirm update</cm-button>
  <cm-dialog id="confirm" title="Confirm update" description="Apply the displayed change?">
    <form method="get">
      <input type="hidden" name="demo" value="compositions">
      <cm-button type="submit">Confirm</cm-button>
    </form>
    <razor-slot name="footer"><cm-button data-cm-dialog-close>Cancel</cm-button></razor-slot>
  </cm-dialog>
  <cm-group-box id="panel" title="Panel" collapsible>
    <p>Use GroupBox for a disclosure panel.</p>
  </cm-group-box>
  <cm-theme-switch cookie-name="gallery-theme" :model-value="null" />
  <cm-menu aria-label="Local actions" :items="[['id' => 'copy', 'label' => 'Copy reference']]">
    <razor-slot name="itemCopy"><strong>Copy reference</strong></razor-slot>
  </cm-menu>
  <nav aria-label="Projects pagination"><a href="?demo=compositions&amp;page=1">Page 1</a> <a href="?demo=compositions&amp;page=2">Page 2</a></nav>
</cm-stack>
