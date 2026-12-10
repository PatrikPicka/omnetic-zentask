import {usePageTitle} from '../../hooks/usePageTitle';
import {Box, Flex, Heading, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link, useSearchParams} from 'react-router';
import {useMeQuery} from '../../api/authApi';
import {useListSpacesQuery} from '../../api/spacesApi';
import {useListTodosQuery} from '../../api/todosApi';
import type {Todo} from '../../api/types';
import {AddIcon} from '../../components/icons';
import {Button, Card, EmptyState, QueryState} from '../../components/ui';
import {formatLongDate, getFirstName} from '../../lib/format';
import {splitTodos} from '../../lib/todos';
import {SpaceFilter} from './SpaceFilter';
import {TodoItem} from './TodoItem';
import {useTodoActions} from './useTodoActions';

function Section({
  title,
  todos,
  onToggle,
  onDelete,
}: {
  title: string;
  todos: Todo[];
  onToggle: (todo: Todo, completed?: boolean) => void;
  onDelete: (todo: Todo) => void;
}) {
  return (
    <Box as="section" mt="6" aria-label={title}>
      <Heading
        as="h2"
        fontSize="text.small"
        fontWeight="heading.2"
        pb="2"
        borderBottomWidth="1px"
        borderColor="fill.grayHover"
      >
        {title}
      </Heading>
      <Box as="ul">
        {todos.map((todo) => (
          <TodoItem key={todo.key} todo={todo} onToggle={onToggle} onDelete={onDelete} />
        ))}
      </Box>
    </Box>
  );
}

export function TodoListPage() {
  const {t} = useTranslation();
  usePageTitle(t('todo.listTitle'));
  const [searchParams, setSearchParams] = useSearchParams();
  const spaceId = Number(searchParams.get('space')) || undefined;

  const {data: me} = useMeQuery();
  const spaces = useListSpacesQuery();
  const todos = useListTodosQuery({spaceId}, {refetchOnFocus: true});
  const {toggle, remove} = useTodoActions();

  const selectSpace = (id: number | undefined) => setSearchParams(id ? {space: String(id)} : {});
  const newTaskLink = spaceId ? `/todos/new?space=${spaceId}` : '/todos/new';

  return (
    <Card>
      <Flex justify="space-between" align="flex-start" gap="3" mb="4">
        <Box minW="0">
          <Heading as="h1" fontSize="heading.3" fontWeight="heading.1" overflowWrap="anywhere">
            {t('todo.hello', {name: getFirstName(me?.username ?? '')})}
          </Heading>
          <Text fontSize="text.small" color="text.tertiary">
            {formatLongDate(new Date())}
          </Text>
        </Box>
        <Button asChild flexShrink={0}>
          <Link to={newTaskLink}>
            {t('todo.add')} <AddIcon />
          </Link>
        </Button>
      </Flex>

      <SpaceFilter spaces={spaces.data} selectedId={spaceId} onSelect={selectSpace} />

      <QueryState
        data={todos.data}
        isLoading={todos.isLoading}
        error={todos.error}
        onRetry={todos.refetch}
        errorTitle={t('todo.loadFailed')}
      >
        {(list) => {
          const {open, completed} = splitTodos(list);

          return (
            <Box
              opacity={todos.isFetching && !todos.isLoading ? 0.7 : 1}
              transition="opacity 0.2s ease"
            >
              {open.length > 0 ? (
                <Section
                  title={t('todo.sections.open')}
                  todos={open}
                  onToggle={toggle}
                  onDelete={remove}
                />
              ) : (
                <Box mt="6">
                  <EmptyState
                    title={
                      list.length === 0 ? t('todo.empty.noneTitle') : t('todo.empty.allDoneTitle')
                    }
                    description={
                      list.length === 0
                        ? t('todo.empty.noneDescription')
                        : t('todo.empty.allDoneDescription')
                    }
                  />
                </Box>
              )}
              {completed.length > 0 && (
                <Section
                  title={t('todo.sections.completed')}
                  todos={completed}
                  onToggle={toggle}
                  onDelete={remove}
                />
              )}
            </Box>
          );
        }}
      </QueryState>
    </Card>
  );
}
