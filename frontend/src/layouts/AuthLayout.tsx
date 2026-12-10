import {Box, Flex} from '@chakra-ui/react';
import {Link, Outlet} from 'react-router';
import {Logo} from '../components/icons';

/** Centered column with the logo, for the login and registration cards. */
export function AuthLayout() {
  return (
    <Box maxW="440px" mx="auto" px="4" pt={{base: '10', md: '16'}} pb="12">
      <Flex justify="center" mb="6">
        <Link to="/login" aria-label="Zentask">
          <Box as={Logo} h="8" w="auto" />
        </Link>
      </Flex>
      <Outlet />
    </Box>
  );
}
