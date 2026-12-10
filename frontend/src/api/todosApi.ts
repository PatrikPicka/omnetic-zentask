import {withCompleted} from '../lib/todos';
import {baseApi} from './baseApi';
import type {Todo, TodoCreate, TodoListArgs, TodoUpdate} from './types';

/** Counts on the space chips change with every todo change. */
const SPACE_LIST = {type: 'Space' as const, id: 'LIST'};

export const todosApi = baseApi.injectEndpoints({
  endpoints: (build) => ({
    listTodos: build.query<Todo[], TodoListArgs>({
      query: ({spaceId}) => ({url: '/todos', params: spaceId ? {spaceId} : undefined}),
      providesTags: (todos = []) => [
        {type: 'Todo', id: 'LIST'},
        ...todos.map((todo) => ({type: 'Todo' as const, id: todo.key})),
      ],
    }),
    getTodo: build.query<Todo, string>({
      query: (key) => `/todos/${encodeURIComponent(key)}`,
      providesTags: (_result, _error, key) => [{type: 'Todo', id: key.toUpperCase()}],
    }),
    createTodo: build.mutation<Todo, TodoCreate>({
      query: (body) => ({url: '/todos', method: 'POST', body}),
      invalidatesTags: [{type: 'Todo', id: 'LIST'}, SPACE_LIST],
    }),
    updateTodo: build.mutation<Todo, {key: string} & TodoUpdate>({
      query: ({key, ...body}) => ({
        url: `/todos/${encodeURIComponent(key)}`,
        method: 'PATCH',
        body,
      }),
      invalidatesTags: (_result, _error, {key}) => [{type: 'Todo', id: key}, SPACE_LIST],
    }),
    deleteTodo: build.mutation<void, string>({
      query: (key) => ({url: `/todos/${encodeURIComponent(key)}`, method: 'DELETE'}),
      invalidatesTags: (_result, _error, key) => [{type: 'Todo', id: key}, SPACE_LIST],
    }),
    /**
     * Complete / reopen. Optimistic: every cached list and the detail flip at once, and roll back if the API
     * refuses — the checkbox reacts immediately even on a slow connection.
     */
    setTodoCompleted: build.mutation<Todo, {key: string; completed: boolean}>({
      query: ({key, completed}) => ({
        url: `/todos/${encodeURIComponent(key)}/${completed ? 'complete' : 'incomplete'}`,
        method: 'POST',
      }),
      async onQueryStarted({key, completed}, {dispatch, getState, queryFulfilled}) {
        const patches = [
          dispatch(
            todosApi.util.updateQueryData('getTodo', key, (draft) =>
              Object.assign(draft, withCompleted(draft, completed))
            )
          ),
          ...todosApi.util
            .selectCachedArgsForQuery(getState(), 'listTodos')
            .map((args) =>
              dispatch(
                todosApi.util.updateQueryData('listTodos', args, (draft) =>
                  draft.map((todo) => (todo.key === key ? withCompleted(todo, completed) : todo))
                )
              )
            ),
        ];

        try {
          await queryFulfilled;
        } catch {
          patches.forEach((patch) => patch.undo());
        }
      },
      invalidatesTags: (_result, _error, {key}) => [{type: 'Todo', id: key}, SPACE_LIST],
    }),
  }),
});

export const {
  useListTodosQuery,
  useGetTodoQuery,
  useCreateTodoMutation,
  useUpdateTodoMutation,
  useDeleteTodoMutation,
  useSetTodoCompletedMutation,
} = todosApi;
