/**
 * Turns a plain token tree (`{text: {primary: '#001141'}}`, as in tokens.ts) into Chakra's token format
 * (`{text: {primary: {value: '#001141'}}}`), so tokens.ts stays framework-free and is the single source of truth.
 */
export type TokenTree = {readonly [key: string | number]: string | number | TokenTree};

export type ChakraTokens<T> = {
  -readonly [K in keyof T]: T[K] extends string | number ? {value: T[K]} : ChakraTokens<T[K]>;
};

export function toChakraTokens<T extends TokenTree>(tree: T): ChakraTokens<T> {
  return Object.fromEntries(
    Object.entries(tree).map(([key, value]) => [
      key,
      typeof value === 'object' ? toChakraTokens(value) : {value},
    ])
  ) as ChakraTokens<T>;
}
