import {Button as ChakraButton, type ButtonProps as ChakraButtonProps} from '@chakra-ui/react';

export type ButtonVariant = 'primary' | 'secondary' | 'danger' | 'subtle';

export interface ButtonProps extends Omit<ChakraButtonProps, 'variant'> {
  variant?: ButtonVariant;
}

/** The prototype's pill buttons: primary (brand blue), secondary (gray), danger (gray with red text). */
const variants: Record<ButtonVariant, ChakraButtonProps> = {
  primary: {
    bg: 'fill.brand',
    color: 'text.white',
    _hover: {bg: 'fill.brandHover'},
    _active: {bg: 'fill.brandHover'},
  },
  secondary: {
    bg: 'fill.gray',
    color: 'text.primary',
    _hover: {bg: 'fill.grayHover'},
    _active: {bg: 'fill.grayHover'},
  },
  danger: {
    bg: 'fill.gray',
    color: 'text.danger',
    _hover: {bg: 'fill.grayHover'},
    _active: {bg: 'fill.grayHover'},
  },
  subtle: {
    bg: 'transparent',
    color: 'text.primary',
    _hover: {bg: 'fill.gray'},
  },
};

export function Button({variant = 'primary', ...props}: ButtonProps) {
  return (
    <ChakraButton
      rounded="button"
      px="5"
      h="10"
      fontSize="text.small"
      fontWeight="text.alternative"
      gap="2"
      transition="background-color 0.15s ease, transform 0.1s ease"
      _focusVisible={{outline: '2px solid', outlineColor: 'border.brand', outlineOffset: '2px'}}
      _disabled={{opacity: 0.6, cursor: 'not-allowed'}}
      {...variants[variant]}
      // Rendered as a link (asChild) it must not get the default type="button".
      type={props.asChild ? undefined : (props.type ?? 'button')}
      {...props}
    />
  );
}
