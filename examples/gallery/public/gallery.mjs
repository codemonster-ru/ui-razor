import { createRuntime } from '/asset/js/runtime.mjs';

const root = document.querySelector('#fixture');
if (root) {
  const runtime = createRuntime();
  const dispose = runtime.observe(root);
  root.addEventListener('click', (event) => {
    const element = event.target instanceof Element ? event.target.closest('[data-gallery-dialog]') : null;
    if (!(element instanceof HTMLElement)) return;
    const dialog = document.getElementById(element.dataset.galleryDialog);
    if (!(dialog instanceof HTMLDialogElement) || !root.contains(dialog)) return;
    element.focus();
    dialog.dispatchEvent(new CustomEvent('cm:dialog-open-request'));
  });
  window.addEventListener('pagehide', () => {
    dispose();
    runtime.stop(root);
  }, { once: true });
}
