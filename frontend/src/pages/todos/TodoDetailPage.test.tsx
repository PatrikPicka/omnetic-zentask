import {fireEvent, screen} from '@testing-library/react';
import {apiError, mockApi} from '../../test/mockApi';
import {makeTodo} from '../../test/fixtures';
import {renderWithProviders} from '../../test/render';
import {TodoDetailPage} from './TodoDetailPage';

describe('TodoDetailPage', () => {
  it('shows the todo addressed by its key, also typed in lower case', async () => {
    mockApi({
      'GET /todos/ZEN-00007': {
        body: makeTodo({
          number: 7,
          title: 'Meeting with Isabelle',
          description: 'Agenda:\n- budget',
        }),
      },
    });

    renderWithProviders(<TodoDetailPage />, {route: '/todos/zen-00007', path: '/todos/:key'});

    expect(await screen.findByRole('heading', {name: 'Meeting with Isabelle'})).toBeInTheDocument();
    expect(screen.getByText('ZEN-00007')).toBeInTheDocument();
    expect(screen.getByText(/Agenda:/)).toHaveTextContent('Agenda: - budget');
    expect(screen.getByRole('link', {name: /edit/i})).toHaveAttribute(
      'href',
      '/todos/ZEN-00007/edit'
    );
    expect(screen.getByRole('checkbox', {name: 'Mark as completed'})).not.toBeChecked();
  });

  it('says so when there is no description', async () => {
    mockApi({'GET /todos/ZEN-00001': {body: makeTodo()}});

    renderWithProviders(<TodoDetailPage />, {route: '/todos/ZEN-00001', path: '/todos/:key'});

    expect(await screen.findByText('No description.')).toBeInTheDocument();
  });

  it('shows a not-found page for a key that does not exist (or belongs to someone else)', async () => {
    mockApi({'GET /todos/ZEN-00099': apiError(404, 'not_found', 'The record was not found.')});

    renderWithProviders(<TodoDetailPage />, {route: '/todos/ZEN-00099', path: '/todos/:key'});

    expect(
      await screen.findByRole('heading', {name: 'Task ZEN-00099 not found'})
    ).toBeInTheDocument();
  });

  it('deletes the todo and leaves the page', async () => {
    const {calls} = mockApi({
      'GET /todos/ZEN-00001': {body: makeTodo()},
      'DELETE /todos/ZEN-00001': {status: 204},
    });

    renderWithProviders(<TodoDetailPage />, {route: '/todos/ZEN-00001', path: '/todos/:key'});
    fireEvent.click(await screen.findByRole('button', {name: 'Delete'}));

    expect(await screen.findByTestId('elsewhere')).toBeInTheDocument();
    expect(calls).toContainEqual(
      expect.objectContaining({method: 'DELETE', path: '/todos/ZEN-00001'})
    );
    expect(await screen.findByText('Task ZEN-00001 deleted')).toBeInTheDocument();
  });
});
