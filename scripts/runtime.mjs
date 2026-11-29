import {
  CmRuntime,
  createCmAccordionController, createCmAdminLayoutController, createCmAppShellController,
  createCmCheckboxController, createCmColumnChooserController, createCmCommandPaletteController,
  createCmDataTableController, createCmDatePickerController, createCmDialogController,
  createCmDrawerController, createCmDropdownController, createCmGroupBoxController,
  createCmInputController, createCmMenuBarController, createCmMenuController,
  createCmNavMenuController, createCmPopoverController, createCmSelectController,
  createCmSetupLayoutController, createCmShellMetricsController, createCmStepperController,
  createCmSwitchController, createCmTableOfContentsController, createCmTabsController,
  createCmThemeSwitchController, createCmTooltipController,
} from '@codemonster-ru/ui-runtime';

export { CmRuntime } from '@codemonster-ru/ui-runtime';
export {
  createCmAccordionController, createCmCheckboxController, createCmDatePickerController,
  createCmDialogController, createCmInputController, createCmSelectController,
  createCmSwitchController, createCmThemeSwitchController,
};

const factories = {
  accordion: createCmAccordionController,
  'admin-layout': createCmAdminLayoutController,
  'app-shell': createCmAppShellController,
  checkbox: createCmCheckboxController,
  'column-chooser': createCmColumnChooserController,
  'command-palette': createCmCommandPaletteController,
  'data-table': createCmDataTableController,
  'date-picker': createCmDatePickerController,
  dialog: createCmDialogController,
  drawer: createCmDrawerController,
  dropdown: createCmDropdownController,
  'group-box': createCmGroupBoxController,
  input: createCmInputController,
  'menu-bar': createCmMenuBarController,
  menu: createCmMenuController,
  'nav-menu': createCmNavMenuController,
  popover: createCmPopoverController,
  select: createCmSelectController,
  'setup-layout': createCmSetupLayoutController,
  'shell-metrics': createCmShellMetricsController,
  stepper: createCmStepperController,
  switch: createCmSwitchController,
  'table-of-contents': createCmTableOfContentsController,
  tabs: createCmTabsController,
  'theme-switch': createCmThemeSwitchController,
  tooltip: createCmTooltipController,
};

export function createRuntime() {
  const runtime = new CmRuntime();
  for (const [name, factory] of Object.entries(factories)) runtime.register(name, factory);
  return runtime;
}
