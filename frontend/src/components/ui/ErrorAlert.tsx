import {Alert} from '@chakra-ui/react';
import type {ReactNode} from 'react';

/** A failed request, shown where its result would be. */
export function ErrorAlert({
  title,
  children,
  action,
}: {
  title: string;
  children?: ReactNode;
  action?: ReactNode;
}) {
  return (
    <Alert.Root status="error" rounded="lg" bg="#FDECEA" color="text.danger" alignItems="center">
      <Alert.Indicator />
      <Alert.Content>
        <Alert.Title fontSize="text.small">{title}</Alert.Title>
        {children && <Alert.Description fontSize="xs">{children}</Alert.Description>}
      </Alert.Content>
      {action}
    </Alert.Root>
  );
}
