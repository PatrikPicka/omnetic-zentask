import {StrictMode} from 'react';
import {createRoot} from 'react-dom/client';
import App from './App';
import {AppProviders} from './AppProviders';
import './i18n/i18n';

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <AppProviders>
      <App />
    </AppProviders>
  </StrictMode>
);
