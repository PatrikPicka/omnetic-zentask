/** Same rule as the API (Space::PREFIX_PATTERN): 2–10 letters or digits, starting with a letter. */
export const PREFIX_PATTERN = /^[A-Z][A-Z0-9]{1,9}$/;

export function normalizePrefix(prefix: string): string {
  return prefix.trim().toUpperCase();
}

export function isValidPrefix(prefix: string): boolean {
  return PREFIX_PATTERN.test(normalizePrefix(prefix));
}

/**
 * Suggests a prefix from a space name: initials of several words, otherwise the first letters.
 * "Omnetic" → "OMN", "Carvago Business" → "CB", "123 Go" → "GO". Empty when nothing usable is left.
 */
export function suggestPrefix(name: string): string {
  const words = name
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toUpperCase()
    .split(/[^A-Z0-9]+/)
    .filter(Boolean);

  const firstLetter = words.findIndex((word) => /^[A-Z]/.test(word));
  if (firstLetter === -1) {
    return '';
  }

  const usable = words.slice(firstLetter);
  const suggestion =
    usable.length > 1 ? usable.map((word) => word[0]).join('') : usable[0].slice(0, 3);

  return suggestion.slice(0, 10).padEnd(2, 'X');
}

/** How a key looks with the configured padding, for the "new space" preview: ("OMN", 1) → "OMN-00001". */
export function previewKey(prefix: string, number = 1, digits = 5): string {
  return `${normalizePrefix(prefix)}-${String(number).padStart(digits, '0')}`;
}
