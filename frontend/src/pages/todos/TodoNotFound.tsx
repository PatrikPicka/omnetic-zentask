import {Heading, Stack, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link} from 'react-router';
import {Button, Card} from '../../components/ui';

export function TodoNotFound({todoKey}: {todoKey: string}) {
  const {t} = useTranslation();

  return (
    <Card>
      <Stack align="center" textAlign="center" gap="2" py="6">
        <Heading as="h1" fontSize="heading.3" fontWeight="heading.1">
          {t('todo.notFound.title', {key: todoKey})}
        </Heading>
        <Text fontSize="text.small" color="text.secondary">
          {t('todo.notFound.description')}
        </Text>
        <Button asChild mt="3">
          <Link to="/">{t('todo.backToList')}</Link>
        </Button>
      </Stack>
    </Card>
  );
}
