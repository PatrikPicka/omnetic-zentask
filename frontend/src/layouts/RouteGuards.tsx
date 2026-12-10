import {Box} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Navigate, Outlet, useLocation} from 'react-router';
import {useMeQuery} from '../api/authApi';
import {Button, ErrorAlert} from '../components/ui';
import {getErrorMessage} from '../lib/errors';
import {FullPageSpinner} from './FullPageSpinner';

interface FromState {
  from?: {pathname: string; search?: string};
}

/** Pages for signed-in users. Not signed in → the login page, which comes back here afterwards. */
export function RequireAuth() {
  const {t} = useTranslation();
  const location = useLocation();
  const {data: me, isLoading, error, refetch} = useMeQuery();

  if (me) {
    return <Outlet />;
  }

  if (isLoading) {
    return <FullPageSpinner />;
  }

  if (error && 'status' in error && error.status === 401) {
    return <Navigate to="/login" replace state={{from: location} satisfies FromState} />;
  }

  // The API itself is not reachable — say so instead of pretending the user is logged out.
  return (
    <Box maxW="440px" mx="auto" mt="16" px="4">
      <ErrorAlert
        title={t('auth.sessionCheckFailed')}
        action={
          <Button variant="secondary" h="8" onClick={() => refetch()}>
            {t('common.retry')}
          </Button>
        }
      >
        {getErrorMessage(error)}
      </ErrorAlert>
    </Box>
  );
}

/** Login and registration: a signed-in user goes straight to where they wanted to be. */
export function PublicOnly() {
  const location = useLocation();
  const {data: me, isLoading} = useMeQuery();

  if (me) {
    const from = (location.state as FromState | null)?.from;
    return <Navigate to={from ? `${from.pathname}${from.search ?? ''}` : '/'} replace />;
  }

  if (isLoading) {
    return <FullPageSpinner />;
  }

  return <Outlet />;
}
