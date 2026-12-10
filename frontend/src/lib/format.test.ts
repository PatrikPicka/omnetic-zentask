import {capitalize, formatLongDate, getFirstName, getInitials} from './format';

describe('formatLongDate', () => {
  it('writes the day, the month name and the year', () => {
    expect(formatLongDate(new Date(2026, 11, 10))).toBe('10 December 2026');
  });
});

describe('capitalize', () => {
  it.each([
    ['anette', 'Anette'],
    ['Anette', 'Anette'],
    ['a', 'A'],
    ['', ''],
  ])('%p → %p', (input, expected) => {
    expect(capitalize(input)).toBe(expected);
  });
});

describe('getInitials', () => {
  it.each([
    ['anette.black', 'AB'],
    ['anette_black', 'AB'],
    ['anette-black-smith', 'AB'],
    ['anette', 'AN'],
    ['x', 'X'],
    ['  ', '?'],
    ['', '?'],
  ])('%p → %p', (username, expected) => {
    expect(getInitials(username)).toBe(expected);
  });
});

describe('getFirstName', () => {
  it.each([
    ['anette.black', 'Anette'],
    ['eddie_murphy', 'Eddie'],
    ['john-doe', 'John'],
    ['isabelle', 'Isabelle'],
    ['.hidden', 'Hidden'],
    ['', ''],
  ])('%p → %p', (username, expected) => {
    expect(getFirstName(username)).toBe(expected);
  });
});
