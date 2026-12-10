import type {SerializedError} from '@reduxjs/toolkit';
import type {FetchBaseQueryError} from '@reduxjs/toolkit/query';
import type {ApiErrorBody} from '../api/types';

export type RequestError = FetchBaseQueryError | SerializedError | undefined;

function isApiErrorBody(data: unknown): data is ApiErrorBody {
  return (
    typeof data === 'object' &&
    data !== null &&
    'error' in data &&
    typeof (data as ApiErrorBody).error?.message === 'string'
  );
}

/**
 * A message for the user from any failed RTK Query request: the API's own message when it sent one
 * (they are written for users), otherwise a generic text by the kind of failure.
 */
export function getErrorMessage(
  error: RequestError,
  fallback = 'Something went wrong. Please try again.'
): string {
  if (!error) {
    return fallback;
  }

  if ('status' in error) {
    if (isApiErrorBody(error.data)) {
      return error.data.error.message;
    }

    if (error.status === 'FETCH_ERROR') {
      return 'Cannot reach the server. Check your connection and try again.';
    }

    if (error.status === 'TIMEOUT_ERROR') {
      return 'The server took too long to answer. Please try again.';
    }

    if (error.status === 'PARSING_ERROR' && error.originalStatus >= 500) {
      return 'The server is not available right now. Please try again in a moment.';
    }

    return fallback;
  }

  return error.message ?? fallback;
}

/** Field → message from a 422 validation_failed response, for showing errors next to form fields. */
export function getFieldErrors(error: RequestError): Record<string, string> {
  if (error && 'status' in error && isApiErrorBody(error.data)) {
    return error.data.error.violations ?? {};
  }

  return {};
}

export function getErrorCode(error: RequestError): string | undefined {
  if (error && 'status' in error && isApiErrorBody(error.data)) {
    return error.data.error.code;
  }

  return undefined;
}

export function isNotFound(error: RequestError): boolean {
  return !!error && 'status' in error && error.status === 404;
}
