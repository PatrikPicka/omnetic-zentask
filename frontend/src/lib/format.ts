/** "10 December 2026" — the date line under the greeting. */
export function formatLongDate(date: Date, locale = 'en-GB'): string {
  return date.toLocaleDateString(locale, {day: 'numeric', month: 'long', year: 'numeric'});
}

/** "anette" → "Anette" (usernames are stored in lower case). */
export function capitalize(text: string): string {
  return text.charAt(0).toUpperCase() + text.slice(1);
}

/**
 * Up to two letters for the avatar: "anette.black" → "AB", "anette" → "AN", "" → "?".
 * Usernames may contain dots, dashes and underscores; each starts a new "word".
 */
export function getInitials(username: string): string {
  const words = username
    .trim()
    .split(/[\s._-]+/)
    .filter(Boolean);

  if (words.length === 0) {
    return '?';
  }

  if (words.length === 1) {
    return words[0].slice(0, 2).toUpperCase();
  }

  return (words[0][0] + words[1][0]).toUpperCase();
}

/** The name for the greeting — the first "word" of the username: "anette.black" → "Anette", "" → "". */
export function getFirstName(username: string): string {
  return capitalize(
    username
      .trim()
      .split(/[\s._-]+/)
      .find(Boolean) ?? ''
  );
}
