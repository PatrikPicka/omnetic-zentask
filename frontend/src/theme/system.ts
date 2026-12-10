import {createSystem, defaultConfig, defineConfig} from '@chakra-ui/react';
import {toChakraTokens} from './toChakraTokens';
import {colors, fontFamily, fontSizes, fontWeights, radii} from './tokens';

export const monoFontFamily = 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';

/**
 * Chakra UI system built from src/theme/tokens.ts (the design hand-off maps them 1:1 onto createSystem).
 * Components use the tokens by path: `color="text.secondary"`, `bg="fill.brand"`, `fontSize="heading.3"`,
 * `rounded="button"`. The `brand` palette lets Chakra's own parts (checkbox, focus rings) use the brand blue.
 */
const config = defineConfig({
  globalCss: {
    'html, body': {
      bg: 'fill.gray',
      color: 'text.primary',
      fontFamily: 'body',
      fontSize: 'text.base',
      lineHeight: '1.5',
    },
    '#root': {minHeight: '100dvh'},
  },
  theme: {
    tokens: {
      colors: toChakraTokens(colors),
      fonts: {
        body: {value: fontFamily},
        heading: {value: fontFamily},
        mono: {value: monoFontFamily},
      },
      fontSizes: toChakraTokens(fontSizes),
      fontWeights: toChakraTokens(fontWeights),
      radii: toChakraTokens(radii),
      shadows: {
        card: {value: '0 1px 2px rgba(0, 17, 65, 0.05)'},
        menu: {value: '0 4px 16px rgba(0, 17, 65, 0.18)'},
      },
    },
    semanticTokens: {
      colors: {
        brand: {
          solid: {value: '{colors.fill.brand}'},
          contrast: {value: '{colors.text.white}'},
          fg: {value: '{colors.fill.brand}'},
          muted: {value: 'rgba(15, 98, 254, 0.2)'},
          subtle: {value: 'rgba(15, 98, 254, 0.1)'},
          emphasized: {value: '{colors.fill.brandHover}'},
          focusRing: {value: '{colors.border.brand}'},
        },
      },
    },
  },
});

export const system = createSystem(defaultConfig, config);
