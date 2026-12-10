import {Box} from '@chakra-ui/react';
import {getInitials} from '../../lib/format';

export function Avatar({username}: {username: string}) {
  return (
    <Box
      aria-hidden="true"
      boxSize="6"
      rounded="full"
      bgGradient="to-br"
      gradientFrom="#c99a6b"
      gradientTo="#7a5233"
      color="white"
      fontSize="11px"
      fontWeight="semibold"
      display="grid"
      placeItems="center"
      flexShrink={0}
    >
      {getInitials(username)}
    </Box>
  );
}
