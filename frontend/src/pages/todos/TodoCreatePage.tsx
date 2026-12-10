import {usePageTitle} from '../../hooks/usePageTitle';
import {useTranslation} from 'react-i18next';
import {useNavigate, useSearchParams} from 'react-router';
import {useListSpacesQuery} from '../../api/spacesApi';
import {useCreateTodoMutation} from '../../api/todosApi';
import {Card, QueryState, toaster} from '../../components/ui';
import {TodoForm} from './TodoForm';

export function TodoCreatePage() {
  const {t} = useTranslation();
  usePageTitle(t('todo.form.newTitle'));
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const spaces = useListSpacesQuery();
  const [createTodo, {isLoading, error}] = useCreateTodoMutation();
  const preselected = Number(searchParams.get('space')) || undefined;
  const backTo = preselected ? `/?space=${preselected}` : '/';

  return (
    <Card>
      <QueryState
        data={spaces.data}
        isLoading={spaces.isLoading}
        error={spaces.error}
        onRetry={spaces.refetch}
      >
        {(list) => (
          <TodoForm
            heading={t('todo.form.newTitle')}
            spaces={list}
            initialValues={{
              title: '',
              description: '',
              spaceId: list.some((space) => space.id === preselected) ? preselected : list[0]?.id,
            }}
            backTo={backTo}
            cancelLabel={t('common.cancel')}
            submitLabel={t('todo.form.create')}
            isSubmitting={isLoading}
            error={error}
            onCancel={() => navigate(backTo)}
            onSubmit={async (values) => {
              try {
                const todo = await createTodo({
                  title: values.title,
                  description: values.description || null,
                  spaceId: values.spaceId,
                }).unwrap();
                toaster.create({type: 'success', title: t('todo.created', {key: todo.key})});
                navigate(`/?space=${todo.space.id}`);
              } catch {
                // Shown by the form from the mutation state.
              }
            }}
          />
        )}
      </QueryState>
    </Card>
  );
}
