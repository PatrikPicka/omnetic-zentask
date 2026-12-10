import {Checkbox as ChakraCheckbox} from '@chakra-ui/react';
import type {ReactNode} from 'react';

export interface CheckboxProps {
  checked: boolean;
  onChange: (checked: boolean) => void;
  /** Visible label; without it, give `aria-label`. */
  label?: ReactNode;
  'aria-label'?: string;
  disabled?: boolean;
}

/** The prototype's round check: gray ring when open, brand-blue disc with a tick when done. */
export function Checkbox({checked, onChange, label, disabled, ...rest}: CheckboxProps) {
  return (
    <ChakraCheckbox.Root
      checked={checked}
      onCheckedChange={(details) => onChange(details.checked === true)}
      disabled={disabled}
      colorPalette="brand"
      cursor={disabled ? 'not-allowed' : 'pointer'}
      gap="2"
      onClick={(event) => event.stopPropagation()}
    >
      {/*
        The native input never toggles itself (the click is cancelled after Ark has read it): it follows the
        `checked` prop through Ark instead. So it cannot stay ticked when the change is refused, e.g. an optimistic
        update the API rolled back before React rendered again.
      */}
      <ChakraCheckbox.HiddenInput
        aria-label={rest['aria-label']}
        onClick={(event) => event.preventDefault()}
      />
      <ChakraCheckbox.Control
        rounded="full"
        boxSize="5"
        borderWidth="1.5px"
        borderColor={checked ? 'fill.brand' : 'border.gray'}
        bg={checked ? 'fill.brand' : 'fill.white'}
        transition="all 0.15s ease"
        _hover={{borderColor: 'border.brand'}}
      >
        <ChakraCheckbox.Indicator />
      </ChakraCheckbox.Control>
      {label && (
        <ChakraCheckbox.Label fontSize="text.small" fontWeight="text.alternative">
          {label}
        </ChakraCheckbox.Label>
      )}
    </ChakraCheckbox.Root>
  );
}
