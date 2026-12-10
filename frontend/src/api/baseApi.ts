import {
  type BaseQueryFn,
  createApi,
  type FetchArgs,
  fetchBaseQuery,
  type FetchBaseQueryError,
} from '@reduxjs/toolkit/query/react';

/** Sent with every request; the API rejects state-changing requests without it (CSRF protection). */
export const CSRF_HEADER = 'X-Requested-With';
export const CSRF_VALUE = 'zentask';

const rawBaseQuery = fetchBaseQuery({
  baseUrl: '/api/v1',
  // The session lives in an HttpOnly cookie on the same origin — nothing is stored in JavaScript.
  credentials: 'same-origin',
  timeout: 15_000,
  prepareHeaders: (headers) => {
    headers.set(CSRF_HEADER, CSRF_VALUE);
    headers.set('Accept', 'application/json');
    return headers;
  },
});

/**
 * When the session ends (expired, logged out in another tab) any request answers 401: forget every cached
 * response, so the auth guard re-checks /auth/me and sends the user to the login page.
 */
const baseQuery: BaseQueryFn<string | FetchArgs, unknown, FetchBaseQueryError> = async (
  args,
  api,
  extraOptions
) => {
  const result = await rawBaseQuery(args, api, extraOptions);
  const url = typeof args === 'string' ? args : args.url;

  if (result.error?.status === 401 && !url.startsWith('/auth/')) {
    api.dispatch(baseApi.util.resetApiState());
  }

  return result;
};

export const baseApi = createApi({
  reducerPath: 'api',
  baseQuery,
  tagTypes: ['Me', 'Space', 'Todo', 'Document'],
  endpoints: () => ({}),
});
