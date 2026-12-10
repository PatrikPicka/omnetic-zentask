import {fireEvent, screen, waitFor, within} from '@testing-library/react';
import {apiError, mockApi} from '../../test/mockApi';
import {makeSpace, makeTodo, user} from '../../test/fixtures';
import {renderWithProviders} from '../../test/render';
import {TodoListPage} from './TodoListPage';

const spaces = [
  makeSpace({openTodoCount: 2, todoCount: 3}),
  makeSpace({id: 2, name: 'Omnetic', prefix: 'OMN'}),
];

describe('TodoListPage', () => {
  it('greets the user and splits the todos into To-do and Completed', async () => {
    mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos': {
        body: [
          makeTodo({number: 1, title: 'Meeting with the contributors', description: 'Lorem ipsum'}),
          makeTodo({number: 2, title: 'Lunch with Eddie'}),
          makeTodo({
            number: 3,
            title: 'Work on the first book chapter',
            completed: true,
            completedAt: '2026-12-02T10:00:00+00:00',
          }),
        ],
      },
    });

    renderWithProviders(<TodoListPage />);

    expect(await screen.findByRole('heading', {name: 'Hello Anette!'})).toBeInTheDocument();
    const open = await screen.findByRole('region', {name: 'To-do'});
    expect(within(open).getAllByRole('listitem')).toHaveLength(2);
    expect(within(open).getByText('ZEN-00001')).toBeInTheDocument();
    expect(within(open).getByText('Lorem ipsum')).toBeInTheDocument();
    const completed = screen.getByRole('region', {name: 'Completed'});
    expect(within(completed).getByText('Work on the first book chapter')).toBeInTheDocument();
    expect(screen.getByRole('link', {name: /add task/i})).toHaveAttribute('href', '/todos/new');
  });

  it('celebrates when everything is done', async () => {
    mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos': {body: [makeTodo({completed: true, completedAt: '2026-12-02T10:00:00+00:00'})]},
    });

    renderWithProviders(<TodoListPage />);

    expect(await screen.findByText('You are amazing!')).toBeInTheDocument();
    expect(screen.getByText('There is no more task to do.')).toBeInTheDocument();
  });

  it('completes a todo from its checkbox and calls the API with the CSRF header', async () => {
    let todo = makeTodo({title: 'Lunch with Eddie'});
    const {calls} = mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos': () => ({body: [todo]}),
      'POST /todos/ZEN-00001/complete': () => {
        todo = {...todo, completed: true, completedAt: '2026-12-10T10:00:00+00:00'};
        return {body: todo};
      },
    });

    renderWithProviders(<TodoListPage />);
    fireEvent.click(await screen.findByRole('checkbox', {name: 'Complete Lunch with Eddie'}));

    const completed = await screen.findByRole('region', {name: 'Completed'});
    expect(
      within(completed).getByRole('checkbox', {name: 'Mark Lunch with Eddie as incomplete'})
    ).toBeChecked();
    await waitFor(() =>
      expect(calls.map((call) => `${call.method} ${call.path}`)).toContain(
        'POST /todos/ZEN-00001/complete'
      )
    );
    expect(calls.find((call) => call.method === 'POST')?.headers.get('X-Requested-With')).toBe(
      'zentask'
    );
  });

  it('puts the todo back when the API refuses to complete it', async () => {
    mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos': {body: [makeTodo({title: 'Lunch with Eddie'})]},
      'POST /todos/ZEN-00001/complete': apiError(
        500,
        'server_error',
        'Something went wrong on our side.'
      ),
    });

    renderWithProviders(<TodoListPage />);
    fireEvent.click(await screen.findByRole('checkbox', {name: 'Complete Lunch with Eddie'}));

    expect(await screen.findByText('Could not complete ZEN-00001')).toBeInTheDocument();
    await waitFor(() =>
      expect(screen.queryByRole('region', {name: 'Completed'})).not.toBeInTheDocument()
    );
    expect(screen.getByRole('checkbox', {name: 'Complete Lunch with Eddie'})).not.toBeChecked();
  });

  it('filters by the space from the URL and keeps it for a new task', async () => {
    const {calls} = mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos?spaceId=2': {body: []},
    });

    renderWithProviders(<TodoListPage />, {route: '/?space=2'});

    expect(await screen.findByText('Nothing here yet')).toBeInTheDocument();
    expect(screen.getByRole('button', {name: /omnetic/i})).toHaveAttribute('aria-pressed', 'true');
    expect(screen.getByRole('link', {name: /add task/i})).toHaveAttribute(
      'href',
      '/todos/new?space=2'
    );
    expect(calls.map((call) => call.path)).toContain('/todos?spaceId=2');
  });

  it('tells the user when the list cannot be loaded', async () => {
    mockApi({
      'GET /auth/me': {body: user},
      'GET /spaces': {body: spaces},
      'GET /todos': apiError(500, 'server_error', 'Something went wrong on our side.'),
    });

    renderWithProviders(<TodoListPage />);

    expect(await screen.findByText('Could not load your tasks')).toBeInTheDocument();
    expect(screen.getByText('Something went wrong on our side.')).toBeInTheDocument();
  });
});
