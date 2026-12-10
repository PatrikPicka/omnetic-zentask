import {Box, Skeleton, Stack} from '@chakra-ui/react';
import type {ReactNode} from 'react';
import {useTranslation} from 'react-i18next';
import {getErrorMessage, type RequestError} from '../../lib/errors';
import {Button} from './Button';
import {ErrorAlert} from './ErrorAlert';

interface QueryStateProps<T> {
  data: T | undefined;
  isLoading: boolean;
  error: RequestError;
  onRetry?: () => void;
  /** Shown while the first response is on its way (default: three skeleton rows). */
  loading?: ReactNode;
  errorTitle?: string;
  children: (data: T) => ReactNode;
}

/**
 * The three states of fetched data in one place: loading (skeleton), error (message from the API + retry),
 * success (render the data). Refetches keep the previous data on screen.
 */
export function QueryState<T>({
  data,
  isLoading,
  error,
  onRetry,
  loading,
  errorTitle,
  children,
}: QueryStateProps<T>) {
  const {t} = useTranslation();

  if (data !== undefined) {
    return <>{children(data)}</>;
  }

  if (error) {
    return (
      <ErrorAlert
        title={errorTitle ?? t('common.loadFailed')}
        action={
          onRetry && (
            <Button variant="secondary" h="8" onClick={onRetry}>
              {t('common.retry')}
            </Button>
          )
        }
      >
        {getErrorMessage(error)}
      </ErrorAlert>
    );
  }

  if (isLoading) {
    return (
      <>
        {loading ?? (
          <Stack gap="4" py="3" aria-busy="true" aria-label={t('common.loading')}>
            {[0, 1, 2].map((row) => (
              <Box key={row} display="flex" gap="3">
                <Skeleton boxSize="5" rounded="full" />
                <Stack flex="1" gap="2">
                  <Skeleton h="3.5" w={`${70 - row * 15}%`} />
                  <Skeleton h="3" w="90%" />
                </Stack>
              </Box>
            ))}
          </Stack>
        )}
      </>
    );
  }

  return null;
}
