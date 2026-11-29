import {
  CmRuntime, createCmCheckboxController, createCmDatePickerController,
  createCmInputController, createCmSelectController, createCmSwitchController,
} from '@codemonster-ru/ui-runtime';

export function createRuntime() {
  return new CmRuntime()
    .register('checkbox', createCmCheckboxController)
    .register('date-picker', createCmDatePickerController)
    .register('input', createCmInputController)
    .register('select', createCmSelectController)
    .register('switch', createCmSwitchController);
}
