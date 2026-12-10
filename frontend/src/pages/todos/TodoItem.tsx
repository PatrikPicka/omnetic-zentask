import {Box, Flex, LinkBox, LinkOverlay, Text} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link, useNavigate} from 'react-router';
import type {Todo} from '../../api/types';
import {CheckIcon, DeleteIcon, EditIcon} from '../../components/icons';
import {Checkbox, KeyBadge, QuickActionsMenu} from '../../components/ui';

interface TodoItemProps {
  todo: Todo;
  /** `completed` omitted = flip the current state. */
  onToggle: (todo: Todo, completed?: boolean) => void;
  onDelete: (todo: Todo) => void;
}

/** One row of the list: check, title with key, description preview, quick actions. The row opens the detail. */
export function TodoItem({todo, onToggle, onDelete}: TodoItemProps) {
  const {t} = useTranslation();
  const navigate = useNavigate();

  return (
    <LinkBox
      as="li"
      listStyleType="none"
      display="flex"
      gap="3"
      alignItems="flex-start"
      py="3"
      px="2"
      mx="-2"
      rounded="lg"
      transition="background-color 0.15s ease"
      _hover={{bg: 'fill.gray'}}
      data-testid={`todo-${todo.key}`}
    >
      <Box pt="0.5" position="relative" zIndex="1">
        <Checkbox
          checked={todo.completed}
          onChange={(completed) => onToggle(todo, completed)}
          aria-label={t(todo.completed ? 'todo.markIncompleteNamed' : 'todo.completeNamed', {
            title: todo.title,
          })}
        />
      </Box>

      <Box flex="1" minW="0">
        <Flex align="baseline" gap="2" wrap="wrap">
          <LinkOverlay asChild>
            <Link to={`/todos/${todo.key}`}>
              <Text
                as="span"
                fontSize="text.small"
                fontWeight="text.alternative"
                color={todo.completed ? 'text.tertiary' : 'text.primary'}
                textDecoration={todo.completed ? 'line-through' : undefined}
                overflowWrap="anywhere"
              >
                {todo.title}
              </Text>
            </Link>
          </LinkOverlay>
          <KeyBadge>{todo.key}</KeyBadge>
        </Flex>
        {todo.description && (
          <Text fontSize="xs" color="text.tertiary" mt="0.5" lineClamp={2} overflowWrap="anywhere">
            {todo.description}
          </Text>
        )}
      </Box>

      <Box position="relative" zIndex="1">
        <QuickActionsMenu
          label={t('todo.actionsFor', {title: todo.title})}
          actions={[
            {
              value: 'toggle',
              label: todo.completed ? t('todo.markIncomplete') : t('todo.complete'),
              icon: <CheckIcon />,
              onSelect: () => onToggle(todo),
            },
            {
              value: 'edit',
              label: t('todo.edit'),
              icon: <EditIcon />,
              onSelect: () => navigate(`/todos/${todo.key}/edit`),
            },
            {
              value: 'delete',
              label: t('todo.delete'),
              icon: <DeleteIcon />,
              danger: true,
              onSelect: () => onDelete(todo),
            },
          ]}
        />
      </Box>
    </LinkBox>
  );
}
