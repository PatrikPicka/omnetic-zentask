import {usePageTitle} from '../../hooks/usePageTitle';
import {Box, Flex, Heading, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {useListSpacesQuery} from '../../api/spacesApi';
import {BackButton, Card, QueryState} from '../../components/ui';
import {SpaceCreateForm} from './SpaceCreateForm';
import {SpaceRow} from './SpaceRow';

export function SpacesPage() {
  const {t} = useTranslation();
  usePageTitle(t('spaces.title'));
  const spaces = useListSpacesQuery();

  return (
    <Card>
      <Flex align="center" gap="3" mb="2">
        <BackButton to="/" />
        <Heading as="h1" fontSize="heading.3" fontWeight="heading.1">
          {t('spaces.title')}
        </Heading>
      </Flex>
      <Text fontSize="text.small" color="text.secondary" mb="6">
        {t('spaces.intro')}
      </Text>

      <SpaceCreateForm />

      <QueryState
        data={spaces.data}
        isLoading={spaces.isLoading}
        error={spaces.error}
        onRetry={spaces.refetch}
      >
        {(list) => (
          <Box as="ul">
            {list.map((space) => (
              <SpaceRow
                key={`${space.id}-${space.name}`}
                space={space}
                canDelete={list.length > 1}
              />
            ))}
          </Box>
        )}
      </QueryState>
    </Card>
  );
}
