import {usePageTitle} from '../hooks/usePageTitle';
import {Heading, Stack, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link} from 'react-router';
import {Flower} from '../components/icons';
import {Button, Card} from '../components/ui';

export function NotFoundPage() {
  const {t} = useTranslation();
  usePageTitle(t('notFound.title'));

  return (
    <Card maxW="440px" mx="auto" mt="16">
      <Stack align="center" textAlign="center" gap="2" py="4">
        <Flower width={120} />
        <Heading as="h1" fontSize="heading.3" fontWeight="heading.1" mt="2">
          {t('notFound.title')}
        </Heading>
        <Text fontSize="text.small" color="text.secondary">
          {t('notFound.description')}
        </Text>
        <Button asChild mt="3">
          <Link to="/">{t('todo.backToList')}</Link>
        </Button>
      </Stack>
    </Card>
  );
}
