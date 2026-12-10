import {Text, type TextProps} from '@chakra-ui/react';

/** The todo key (OMN-00001) in the prototype's small monospace style. */
export function KeyBadge({children, ...props}: TextProps) {
  return (
    <Text
      as="span"
      fontFamily="mono"
      fontSize="11px"
      color="text.tertiary"
      letterSpacing="0.02em"
      whiteSpace="nowrap"
      {...props}
    >
      {children}
    </Text>
  );
}
