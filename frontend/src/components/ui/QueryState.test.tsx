import {fireEvent, screen} from '@testing-library/react';
import {renderWithProviders} from '../../test/render';
import {QueryState} from './QueryState';

describe('QueryState', () => {
  it('shows the loading placeholder before the first response', () => {
    renderWithProviders(
      <QueryState data={undefined} isLoading error={undefined}>
        {() => 'content'}
      </QueryState>
    );

    expect(screen.getByLabelText('Loading…')).toHaveAttribute('aria-busy', 'true');
    expect(screen.queryByText('content')).not.toBeInTheDocument();
  });

  it('shows the message from the API with a retry button', () => {
    const onRetry = jest.fn();
    renderWithProviders(
      <QueryState
        data={undefined}
        isLoading={false}
        error={{
          status: 500,
          data: {error: {code: 'server_error', message: 'The database is asleep.'}},
        }}
        onRetry={onRetry}
        errorTitle="Could not load your tasks"
      >
        {() => 'content'}
      </QueryState>
    );

    expect(screen.getByText('Could not load your tasks')).toBeInTheDocument();
    expect(screen.getByText('The database is asleep.')).toBeInTheDocument();
    fireEvent.click(screen.getByRole('button', {name: 'Try again'}));
    expect(onRetry).toHaveBeenCalledTimes(1);
  });

  it('renders the data, also while a refetch has failed', () => {
    renderWithProviders(
      <QueryState
        data={['a', 'b']}
        isLoading={false}
        error={{status: 'FETCH_ERROR', error: 'offline'}}
      >
        {(items) => items.join(', ')}
      </QueryState>
    );

    expect(screen.getByText('a, b')).toBeInTheDocument();
  });
});
