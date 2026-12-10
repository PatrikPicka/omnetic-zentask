import {renderHook} from '@testing-library/react';
import {usePageTitle} from './usePageTitle';

describe('usePageTitle', () => {
  it('appends the app name', () => {
    renderHook(() => usePageTitle('Tasks'));

    expect(document.title).toBe('Tasks - Zentask');
  });

  it('follows the title when it changes, e.g. once the data is loaded', () => {
    const {rerender} = renderHook(({title}) => usePageTitle(title), {
      initialProps: {title: 'ZEN-00001'},
    });
    rerender({title: 'ZEN-00001 Lunch with Eddie'});

    expect(document.title).toBe('ZEN-00001 Lunch with Eddie - Zentask');
  });

  it('falls back to the app name alone', () => {
    renderHook(() => usePageTitle(undefined));

    expect(document.title).toBe('Zentask');
  });
});
