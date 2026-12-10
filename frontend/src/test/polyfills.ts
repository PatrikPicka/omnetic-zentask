/* Browser APIs jsdom lacks. Runs (jest `setupFiles`) before any test module is imported. */
import {TextDecoder, TextEncoder} from 'util';
// fetch, Request, Response and Headers for RTK Query; each test stubs `fetch` itself (see mockApi.ts).
import 'whatwg-fetch';

// jsdom lacks a few browser APIs that React Router and Chakra UI use.
Object.assign(globalThis, {TextEncoder, TextDecoder});

if (!globalThis.structuredClone) {
  globalThis.structuredClone = <T>(value: T): T => JSON.parse(JSON.stringify(value));
}

if (!window.matchMedia) {
  window.matchMedia = (query: string) =>
    ({
      matches: false,
      media: query,
      onchange: null,
      addListener: () => {},
      removeListener: () => {},
      addEventListener: () => {},
      removeEventListener: () => {},
      dispatchEvent: () => false,
    }) as MediaQueryList;
}

class ResizeObserverStub {
  observe() {}
  unobserve() {}
  disconnect() {}
}
if (!('ResizeObserver' in window)) {
  Object.assign(window, {ResizeObserver: ResizeObserverStub});
}

if (!Element.prototype.scrollTo) {
  Element.prototype.scrollTo = () => {};
}
