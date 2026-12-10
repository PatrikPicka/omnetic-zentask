import {isValidPrefix, normalizePrefix, previewKey, suggestPrefix} from './prefix';

describe('prefix rules', () => {
  it.each([
    ['OMN', true],
    ['omn', true],
    [' crv ', true],
    ['A1', true],
    ['ABCDEFGHIJ', true],
    ['A', false],
    ['1AB', false],
    ['OM-N', false],
    ['ABCDEFGHIJK', false],
    ['', false],
  ])('%p valid: %p', (prefix, valid) => {
    expect(isValidPrefix(prefix)).toBe(valid);
  });

  it('normalises to upper case without spaces', () => {
    expect(normalizePrefix('  omn ')).toBe('OMN');
  });
});

describe('suggestPrefix', () => {
  it.each([
    ['Omnetic', 'OMN'],
    ['Carvago Business', 'CB'],
    ['Žluťoučký kůň', 'ZK'],
    ['123 Go', 'GO'],
    ['A', 'AX'],
    ['!!!', ''],
    ['', ''],
  ])('%p → %p', (name, expected) => {
    expect(suggestPrefix(name)).toBe(expected);
  });

  it('always suggests a valid prefix when it suggests one', () => {
    for (const name of ['Omnetic', 'a b c d e f g h i j k l', 'x', 'Data 2026']) {
      expect(isValidPrefix(suggestPrefix(name))).toBe(true);
    }
  });
});

describe('previewKey', () => {
  it('pads the number like the API', () => {
    expect(previewKey('omn')).toBe('OMN-00001');
    expect(previewKey('CRV', 42, 3)).toBe('CRV-042');
  });
});
