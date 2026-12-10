import {Box, Stack, Text} from '@chakra-ui/react';
import type {ReactNode} from 'react';
import {Flower} from '../icons';

export function EmptyState({
  title,
  description,
  action,
}: {
  title: string;
  description: string;
  action?: ReactNode;
}) {
  return (
    <Stack align="center" textAlign="center" gap="1" pt="2" pb="4">
      <Box as={Flower} w="150px" h="auto" />
      <Text fontSize="text.small" fontWeight="semibold" mt="2">
        {title}
      </Text>
      <Text fontSize="xs" color="text.secondary">
        {description}
      </Text>
      {action && <Box mt="3">{action}</Box>}
    </Stack>
  );
}
