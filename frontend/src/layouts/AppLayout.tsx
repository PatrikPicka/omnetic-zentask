import {Box, Flex, HStack, Menu, Portal, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link, Outlet, useLocation, useNavigate} from 'react-router';
import {useMeQuery} from '../api/authApi';
import {Logo} from '../components/icons';
import {Avatar, Button} from '../components/ui';
import {useSignOut} from '../hooks/useSignOut';

/** Top bar (logo, user menu) above the page; the docs pages are wider and also open to visitors. */
export function AppLayout({wide = false}: {wide?: boolean}) {
  const {t} = useTranslation();
  const navigate = useNavigate();
  const location = useLocation();
  const {data: me} = useMeQuery();
  const {signOut} = useSignOut();

  return (
    <Box maxW={wide ? '1100px' : '760px'} mx="auto" px="4" pb="12">
      <Flex as="header" align="center" justify="space-between" py="6" gap="4">
        <Link to={me ? '/' : '/login'} aria-label={t('nav.home')}>
          <Box as={Logo} h="7" w="auto" display="block" />
        </Link>

        {me ? (
          <Menu.Root
            positioning={{placement: 'bottom-end'}}
            onSelect={({value}) => (value === 'logout' ? signOut() : navigate(value))}
          >
            <Menu.Trigger asChild>
              <HStack
                as="button"
                gap="2"
                px="2"
                py="1"
                rounded="full"
                cursor="pointer"
                _hover={{bg: 'fill.grayHover'}}
                aria-label={t('nav.accountMenu')}
              >
                <Avatar username={me.username} />
                <Text fontSize="text.small" fontWeight="text.alternative">
                  {me.username}
                </Text>
              </HStack>
            </Menu.Trigger>
            <Portal>
              <Menu.Positioner>
                <Menu.Content minW="180px" rounded="lg" shadow="menu" p="1">
                  <Menu.Item value="/" rounded="md" fontSize="text.small">
                    {t('nav.tasks')}
                  </Menu.Item>
                  <Menu.Item value="/spaces" rounded="md" fontSize="text.small">
                    {t('nav.spaces')}
                  </Menu.Item>
                  <Menu.Item value="/docs" rounded="md" fontSize="text.small">
                    {t('nav.docs')}
                  </Menu.Item>
                  <Menu.Separator />
                  <Menu.Item value="logout" rounded="md" fontSize="text.small" color="text.danger">
                    {t('nav.logout')}
                  </Menu.Item>
                </Menu.Content>
              </Menu.Positioner>
            </Portal>
          </Menu.Root>
        ) : (
          <Button asChild variant="secondary" h="9">
            <Link to="/login" state={{from: location}}>
              {t('auth.login.submit')}
            </Link>
          </Button>
        )}
      </Flex>

      <Box as="main">
        <Outlet />
      </Box>
    </Box>
  );
}
