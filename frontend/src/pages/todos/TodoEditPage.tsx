import {usePageTitle} from '../../hooks/usePageTitle';
import {useTranslation} from 'react-i18next';
import {useNavigate, useParams} from 'react-router';
import {useGetTodoQuery, useUpdateTodoMutation} from '../../api/todosApi';
import {Card, QueryState, toaster} from '../../components/ui';
import {isNotFound} from '../../lib/errors';
import {TodoForm} from './TodoForm';
import {TodoNotFound} from './TodoNotFound';

export function TodoEditPage() {
  const {t} = useTranslation();
  const navigate = useNavigate();
  const key = (useParams().key ?? '').toUpperCase();
  const todo = useGetTodoQuery(key);
  usePageTitle(t('todo.form.editTitle', {key}));
  const [updateTodo, {isLoading, error}] = useUpdateTodoMutation();
  const detail = `/todos/${key}`;

  if (isNotFound(todo.error)) {
    return <TodoNotFound todoKey={key} />;
  }

  return (
    <Card>
      <QueryState
        data={todo.data}
        isLoading={todo.isLoading}
        error={todo.error}
        onRetry={todo.refetch}
      >
        {(loaded) => (
          <>
            <TodoForm
              // A refetched todo (e.g. edited in another tab) starts the form again from the fresh values.
              key={loaded.updatedAt}
              heading={loaded.title}
              todoKey={loaded.key}
              initialValues={{title: loaded.title, description: loaded.description ?? ''}}
              backTo={detail}
              cancelLabel={t('todo.form.discard')}
              submitLabel={t('todo.form.save')}
              isSubmitting={isLoading}
              error={error}
              onCancel={() => navigate(detail)}
              onSubmit={async (values) => {
                try {
                  await updateTodo({
                    key: loaded.key,
                    title: values.title,
                    description: values.description || null,
                  }).unwrap();
                  toaster.create({type: 'success', title: t('todo.saved', {key: loaded.key})});
                  navigate(detail);
                } catch {
                  // Shown by the form from the mutation state.
                }
              }}
            />
          </>
        )}
      </QueryState>
    </Card>
  );
}
