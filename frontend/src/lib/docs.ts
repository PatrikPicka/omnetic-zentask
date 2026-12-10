/**
 * Links between the Markdown files of _documents ("architecture.md", "./todo-keys.md#keys") become routes of the
 * docs page ("/docs/architecture", "/docs/todo-keys#keys"). Anything else (external links, other files) is left
 * to the browser: null.
 */
export function resolveDocLink(href: string): string | null {
  const match = /^(?:\.\/)?([A-Za-z0-9][A-Za-z0-9_-]*)\.md(#[\w-]*)?$/.exec(href.trim());

  if (!match) {
    return null;
  }

  return `/docs/${match[1].toLowerCase()}${match[2] ?? ''}`;
}
