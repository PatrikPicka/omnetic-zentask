import {useAppDispatch} from './useAppDispatch';
import {useTranslation} from 'react-i18next';

import {useLogoutMutation} from '../api/authApi';
import {baseApi} from '../api/baseApi';
import {toaster} from '../components/ui';
import {getErrorMessage} from '../lib/errors';

/** Logs out and forgets every cached response; the auth guard then shows the login page. */
export function useSignOut() {
  const {t} = useTranslation();
  const dispatch = useAppDispatch();
  const [logout, {isLoading}] = useLogoutMutation();

  const signOut = async () => {
    try {
      await logout().unwrap();
      dispatch(baseApi.util.resetApiState());
    } catch (error) {
      toaster.create({
        type: 'error',
        title: t('auth.logoutFailed'),
        description: getErrorMessage(error as never),
      });
    }
  };

  return {signOut, isSigningOut: isLoading};
}
