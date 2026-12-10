import {useAppDispatch} from '../../hooks/useAppDispatch';

import {authApi} from '../../api/authApi';
import {baseApi} from '../../api/baseApi';
import type {User} from '../../api/types';

/**
 * After login/registration: drop whatever was cached for a previous session and store the new user, which makes
 * PublicOnly redirect to the app.
 */
export function useSignedIn() {
  const dispatch = useAppDispatch();

  return (user: User) => {
    dispatch(baseApi.util.resetApiState());
    dispatch(authApi.util.upsertQueryData('me', undefined, user));
  };
}
