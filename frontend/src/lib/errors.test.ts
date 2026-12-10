import {getErrorCode, getErrorMessage, getFieldErrors, isNotFound} from './errors';

const apiError = (
  status: number,
  code: string,
  message: string,
  violations?: Record<string, string>
) => ({
  status,
  data: {error: {code, message, violations}},
});

describe('getErrorMessage', () => {
  it('uses the message the API wrote for the user', () => {
    expect(
      getErrorMessage(apiError(422, 'business_rule', 'You cannot delete your only space.'))
    ).toBe('You cannot delete your only space.');
  });

  it('explains network failures', () => {
    expect(getErrorMessage({status: 'FETCH_ERROR', error: 'TypeError: Failed to fetch'})).toMatch(
      /Cannot reach the server/
    );
    expect(getErrorMessage({status: 'TIMEOUT_ERROR', error: 'timeout'})).toMatch(/too long/);
  });

  it('explains a proxy error page instead of JSON', () => {
    expect(
      getErrorMessage({
        status: 'PARSING_ERROR',
        originalStatus: 502,
        data: '<html>',
        error: 'SyntaxError',
      })
    ).toMatch(/not available/);
  });

  it('falls back for unknown shapes', () => {
    expect(getErrorMessage({status: 500, data: 'oops'}, 'Could not load')).toBe('Could not load');
    expect(getErrorMessage(undefined, 'Nothing')).toBe('Nothing');
    expect(getErrorMessage({message: 'Serialized'})).toBe('Serialized');
  });
});

describe('getFieldErrors', () => {
  it('returns the violations of a validation error', () => {
    const error = apiError(422, 'validation_failed', 'Check the fields', {prefix: 'Taken'});
    expect(getFieldErrors(error)).toEqual({prefix: 'Taken'});
    expect(getErrorCode(error)).toBe('validation_failed');
  });

  it('is empty for other errors', () => {
    expect(getFieldErrors(apiError(404, 'not_found', 'Missing'))).toEqual({});
    expect(getFieldErrors({status: 'FETCH_ERROR', error: 'x'})).toEqual({});
    expect(getFieldErrors(undefined)).toEqual({});
  });
});

describe('isNotFound', () => {
  it('detects 404 only', () => {
    expect(isNotFound(apiError(404, 'not_found', 'x'))).toBe(true);
    expect(isNotFound(apiError(401, 'unauthenticated', 'x'))).toBe(false);
    expect(isNotFound(undefined)).toBe(false);
  });
});
