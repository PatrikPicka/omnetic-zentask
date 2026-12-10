// jest-dom adds custom jest matchers for asserting on DOM nodes, e.g. expect(element).toHaveTextContent(/react/i).
import '@testing-library/jest-dom';
import {act} from '@testing-library/react';
import {format} from 'util';
import {toaster} from './components/ui';
// Translations are loaded once, like in the app.
import './i18n/i18n';

// The toaster is a module-level store: drop the toasts of one test before the next starts.
afterEach(() => {
  act(() => toaster.remove());
});

// Chakra's toaster and field keep internal stores that update asynchronously (toast timers, field measurements)
// after the awaited assertions; React reports those as "not wrapped in act". Only these two are silenced —
// any other console error still shows.
const consoleError = console.error;
const thirdPartyActWarning =
  /An update to (Toaster|FieldRoot) inside a test was not wrapped in act/;

beforeAll(() => {
  jest.spyOn(console, 'error').mockImplementation((...args: unknown[]) => {
    // React passes the component name either inline or as a %s argument, depending on the build.
    if (thirdPartyActWarning.test(format(...args))) {
      return;
    }
    consoleError(...args);
  });
});
