import {render} from '@testing-library/react';
import type {ReactElement} from 'react';
import {MemoryRouter, Route, Routes} from 'react-router';
import {AppProviders} from '../AppProviders';
import {Toaster} from '../components/ui';
import {createStore} from '../store';

interface Options {
  /** The URL the test starts at. */
  route?: string;
  /** Route pattern for the element, so it can read params (e.g. "/todos/:key"); other URLs render "elsewhere". */
  path?: string;
}

/** Renders with the real store (fresh per test), theme and translations, inside a memory router. */
export function renderWithProviders(
  element: ReactElement,
  {route = '/', path = '/'}: Options = {}
) {
  const store = createStore();

  const result = render(
    <AppProviders store={store} router={false}>
      <MemoryRouter initialEntries={[route]}>
        <Routes>
          <Route path={path} element={element} />
          <Route path="*" element={<div data-testid="elsewhere" />} />
        </Routes>
        <Toaster />
      </MemoryRouter>
    </AppProviders>
  );

  return {store, ...result};
}
