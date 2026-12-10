import {resolveDocLink} from './docs';

describe('resolveDocLink', () => {
  it.each([
    ['architecture.md', '/docs/architecture'],
    ['./todo-keys.md', '/docs/todo-keys'],
    ['README.md', '/docs/readme'],
    ['security.md#csrf', '/docs/security#csrf'],
  ])('%p → %p', (href, route) => {
    expect(resolveDocLink(href)).toBe(route);
  });

  it.each([
    'https://example.com/a.md',
    '../api/openapi/openapi.yaml',
    '/api/docs',
    '#top',
    'mailto:a@b.c',
    '../x.md',
  ])('leaves %p to the browser', (href) => {
    expect(resolveDocLink(href)).toBeNull();
  });
});
