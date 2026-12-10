import {Box, Field, Input, type InputProps, Textarea, type TextareaProps} from '@chakra-ui/react';
import {type ReactNode} from 'react';

interface FieldFrameProps {
  label: string;
  error?: string;
  helper?: ReactNode;
  required?: boolean;
  children: ReactNode;
}

/** Label with the prototype's leading red asterisk, the control, then the error or a helper text. */
function FieldFrame({label, error, helper, required, children}: FieldFrameProps) {
  return (
    <Field.Root invalid={!!error} required={required} mb="4">
      <Field.Label fontSize="xs" fontWeight="normal" gap="1" mb="0.5">
        {required && (
          <Box as="span" color="text.danger" aria-hidden="true">
            *
          </Box>
        )}
        {label}
      </Field.Label>
      {children}
      {error ? (
        <Field.ErrorText color="text.danger" fontSize="xs">
          {error}
        </Field.ErrorText>
      ) : (
        helper && (
          <Field.HelperText fontSize="xs" color="text.tertiary">
            {helper}
          </Field.HelperText>
        )
      )}
    </Field.Root>
  );
}

const controlStyles = {
  bg: 'fill.white',
  borderColor: 'border.gray',
  rounded: 'sm',
  fontSize: 'text.small',
  color: 'text.primary',
  _placeholder: {color: 'text.tertiary'},
  _focusVisible: {
    borderColor: 'border.brand',
    boxShadow: '0 0 0 1px var(--chakra-colors-border-brand)',
  },
  _invalid: {borderColor: 'border.danger'},
} as const;

export interface TextFieldProps extends Omit<InputProps, 'size'> {
  label: string;
  error?: string;
  helper?: ReactNode;
  /** Rendered inside the input on the right (e.g. the password eye). */
  endElement?: ReactNode;
}

export function TextField({label, error, helper, required, endElement, ...props}: TextFieldProps) {
  return (
    <FieldFrame label={label} error={error} helper={helper} required={required}>
      <Box position="relative" w="full">
        <Input h="10" pe={endElement ? '10' : undefined} {...controlStyles} {...props} />
        {endElement && (
          <Box position="absolute" insetEnd="1" top="50%" transform="translateY(-50%)" zIndex="1">
            {endElement}
          </Box>
        )}
      </Box>
    </FieldFrame>
  );
}

export interface TextAreaFieldProps extends TextareaProps {
  label: string;
  error?: string;
  helper?: ReactNode;
}

export function TextAreaField({label, error, helper, required, ...props}: TextAreaFieldProps) {
  return (
    <FieldFrame label={label} error={error} helper={helper} required={required}>
      <Textarea minH="24" resize="vertical" {...controlStyles} {...props} />
    </FieldFrame>
  );
}
