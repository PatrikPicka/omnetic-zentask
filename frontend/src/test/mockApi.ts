import type {ApiErrorBody} from '../api/types';

export interface MockResponse {
  status?: number;
  body?: unknown;
}

type Handler = MockResponse | ((request: {body: unknown; url: URL}) => MockResponse);

export interface RecordedCall {
  method: string;
  path: string;
  body: unknown;
  headers: Headers;
}

/**
 * Replaces `fetch` with a router over `"METHOD /path"` keys (the path below /api/v1, query string included when the
 * key has one). Unknown routes answer 404, so a missing mock shows up as an error in the UI rather than a hang.
 */
export function mockApi(routes: Record<string, Handler>) {
  const calls: RecordedCall[] = [];

  globalThis.fetch = jest.fn(async (input: RequestInfo | URL, init?: RequestInit) => {
    const request = input instanceof Request ? input : new Request(input, init);
    const url = new URL(request.url, window.location.origin);
    const path = url.pathname.replace(/^\/api\/v1/, '');
    const text = request.method === 'GET' ? '' : await request.text();
    const body = text ? JSON.parse(text) : undefined;
    calls.push({method: request.method, path: path + url.search, body, headers: request.headers});

    const handler =
      routes[`${request.method} ${path}${url.search}`] ?? routes[`${request.method} ${path}`];
    const response = typeof handler === 'function' ? handler({body, url}) : (handler ?? notFound());
    const status = response.status ?? 200;

    return new Response(
      status === 204 || response.body === undefined ? null : JSON.stringify(response.body),
      {
        status,
        headers: {'Content-Type': 'application/json'},
      }
    );
  }) as typeof fetch;

  return {calls};
}

export function apiError(
  status: number,
  code: string,
  message: string,
  violations?: Record<string, string>
): MockResponse {
  const body: ApiErrorBody = {error: {code, message, ...(violations ? {violations} : {})}};
  return {status, body};
}

function notFound(): MockResponse {
  return apiError(404, 'not_found', 'The record was not found.');
}
