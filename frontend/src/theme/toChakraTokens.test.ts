import {toChakraTokens} from './toChakraTokens';
import {colors, radii} from './tokens';

describe('toChakraTokens', () => {
  it('wraps every leaf in {value}', () => {
    expect(toChakraTokens({text: {primary: '#001141'}, weight: 500})).toEqual({
      text: {primary: {value: '#001141'}},
      weight: {value: 500},
    });
  });

  it('keeps numeric keys (font sizes by heading level)', () => {
    expect(toChakraTokens({heading: {1: '28px', 2: '24px'}})).toEqual({
      heading: {1: {value: '28px'}, 2: {value: '24px'}},
    });
  });

  it('converts the real design tokens', () => {
    const tokens = toChakraTokens(colors);
    expect(tokens.fill).toMatchObject({brand: {value: '#0F62FE'}});
    expect(toChakraTokens(radii)).toEqual({button: {value: '100px'}});
  });
});
