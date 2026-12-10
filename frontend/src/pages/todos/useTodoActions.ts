import {useTranslation} from 'react-i18next';
import {useDeleteTodoMutation, useSetTodoCompletedMutation} from '../../api/todosApi';
import type {Todo} from '../../api/types';
import {toaster} from '../../components/ui';
import {getErrorMessage} from '../../lib/errors';

/** Complete / reopen / delete with the user told about the result — shared by the list and the detail. */
export function useTodoActions() {
  const {t} = useTranslation();
  const [setCompleted] = useSetTodoCompletedMutation();
  const [deleteTodo, {isLoading: isDeleting}] = useDeleteTodoMutation();

  const toggle = async (todo: Todo, completed = !todo.completed) => {
    try {
      await setCompleted({key: todo.key, completed}).unwrap();
    } catch (error) {
      toaster.create({
        type: 'error',
        title: completed
          ? t('todo.completeFailed', {key: todo.key})
          : t('todo.reopenFailed', {key: todo.key}),
        description: getErrorMessage(error as never),
      });
    }
  };

  /** Resolves true when the todo was deleted. */
  const remove = async (todo: Todo): Promise<boolean> => {
    try {
      await deleteTodo(todo.key).unwrap();
      toaster.create({type: 'success', title: t('todo.deleted', {key: todo.key})});
      return true;
    } catch (error) {
      toaster.create({
        type: 'error',
        title: t('todo.deleteFailed', {key: todo.key}),
        description: getErrorMessage(error as never),
      });
      return false;
    }
  };

  return {toggle, remove, isDeleting};
}
