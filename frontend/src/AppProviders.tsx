import {ChakraProvider} from '@chakra-ui/react';
import type {ReactNode} from 'react';
import {Provider} from 'react-redux';
import {BrowserRouter} from 'react-router';
import {type AppStore, createStore} from './store';
import {system} from './theme/system';

/** Every provider the app needs; tests pass their own store and router. */
const defaultStore = createStore();

export function AppProviders({
  children,
  store,
  router = true,
}: {
  children: ReactNode;
  store?: AppStore;
  router?: boolean;
}) {
  return (
    <Provider store={store ?? defaultStore}>
      <ChakraProvider value={system}>
        {router ? <BrowserRouter>{children}</BrowserRouter> : children}
      </ChakraProvider>
    </Provider>
  );
}
