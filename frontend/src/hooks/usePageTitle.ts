import {useEffect} from 'react';
import {useTranslation} from 'react-i18next';

/**
 * Sets the browser tab title: "Tasks - Zentask", or just "Zentask" without a page title. One call per page
 * component; the last page rendered wins, so layouts and the app shell must not call it.
 */
export function usePageTitle(title?: string) {
  const {t} = useTranslation();
  const appTitle = t('app.title');

  useEffect(() => {
    document.title = title ? `${title} - ${appTitle}` : appTitle;
  }, [title, appTitle]);
}
