import {usePageTitle} from '../../hooks/usePageTitle';
import {Box, Flex, Heading, HStack, Skeleton, Stack, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link, useNavigate, useParams} from 'react-router';
import {useGetTodoQuery} from '../../api/todosApi';
import {ForwardIcon} from '../../components/icons';
import {BackButton, Button, Card, Checkbox, KeyBadge, QueryState} from '../../components/ui';
import {isNotFound} from '../../lib/errors';
import {formatLongDate} from '../../lib/format';
import {TodoNotFound} from './TodoNotFound';
import {useTodoActions} from './useTodoActions';

export function TodoDetailPage() {
  const {t} = useTranslation();
  const navigate = useNavigate();
  const key = (useParams().key ?? '').toUpperCase();
  const {data, isLoading, error, refetch} = useGetTodoQuery(key);
  usePageTitle(data ? `${data.key} ${data.title}` : key);
  const {toggle, remove, isDeleting} = useTodoActions();

  if (isNotFound(error)) {
    return <TodoNotFound todoKey={key} />;
  }

  return (
    <Card>
      <QueryState
        data={data}
        isLoading={isLoading}
        error={error}
        onRetry={refetch}
        errorTitle={t('todo.detailLoadFailed')}
        loading={
          <Stack gap="4" aria-busy="true" aria-label={t('common.loading')}>
            <Skeleton h="7" w="60%" />
            <Skeleton h="4" w="90%" />
            <Skeleton h="4" w="75%" />
          </Stack>
        }
      >
        {(todo) => (
          <>
            <Flex align="center" gap="3" mb="6">
              <BackButton to={`/?space=${todo.space.id}`} />
              <Heading
                as="h1"
                fontSize="heading.3"
                fontWeight="heading.1"
                overflowWrap="anywhere"
                minW="0"
              >
                {todo.title}
              </Heading>
              <KeyBadge>{todo.key}</KeyBadge>
            </Flex>

            <Text fontSize="text.small" whiteSpace="pre-wrap" overflowWrap="anywhere" mb="6">
              {todo.description ?? (
                <Box as="span" color="text.tertiary">
                  {t('todo.noDescription')}
                </Box>
              )}
            </Text>

            <HStack gap="4" wrap="wrap" fontSize="xs" color="text.tertiary" mb="6">
              <Text>{t('todo.inSpace', {space: todo.space.name})}</Text>
              <Text>{t('todo.createdOn', {date: formatLongDate(new Date(todo.createdAt))})}</Text>
              {todo.completedAt && (
                <Text>
                  {t('todo.completedOn', {date: formatLongDate(new Date(todo.completedAt))})}
                </Text>
              )}
            </HStack>

            <Flex gap="3" align="center" wrap="wrap">
              <Button asChild>
                <Link to={`/todos/${todo.key}/edit`}>
                  {t('todo.edit')} <ForwardIcon />
                </Link>
              </Button>
              <Box px="2">
                <Checkbox
                  checked={todo.completed}
                  onChange={(completed) => toggle(todo, completed)}
                  label={todo.completed ? t('todo.markIncomplete') : t('todo.markCompleted')}
                />
              </Box>
              <Button
                variant="danger"
                loading={isDeleting}
                onClick={async () => {
                  if (await remove(todo)) {
                    navigate(`/?space=${todo.space.id}`, {replace: true});
                  }
                }}
              >
                {t('todo.delete')}
              </Button>
            </Flex>
          </>
        )}
      </QueryState>
    </Card>
  );
}
