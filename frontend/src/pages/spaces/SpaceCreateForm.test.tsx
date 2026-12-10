import {fireEvent, screen} from '@testing-library/react';
import {mockApi} from '../../test/mockApi';
import {renderWithProviders} from '../../test/render';
import {SpaceCreateForm} from './SpaceCreateForm';

const prefixField = () => screen.getByLabelText(/prefix/i);

describe('SpaceCreateForm', () => {
  it('suggests a prefix from the name and previews the first key', async () => {
    mockApi({
      'GET /spaces/prefix-availability?prefix=OMN': {body: {prefix: 'OMN', available: true}},
    });
    renderWithProviders(<SpaceCreateForm />);

    fireEvent.change(screen.getByLabelText(/name/i), {target: {value: 'Omnetic'}});

    expect(prefixField()).toHaveValue('OMN');
    expect(
      await screen.findByText('Available — keys will look like OMN-00001')
    ).toBeInTheDocument();
  });

  it('warns about a prefix the user already used', async () => {
    mockApi({
      'GET /spaces/prefix-availability?prefix=CRV': {body: {prefix: 'CRV', available: false}},
    });
    renderWithProviders(<SpaceCreateForm />);

    fireEvent.change(prefixField(), {target: {value: 'crv'}});

    expect(prefixField()).toHaveValue('CRV');
    expect(await screen.findByText(/You already used CRV/)).toBeInTheDocument();
  });

  it('does not send an invalid prefix', () => {
    const {calls} = mockApi({});
    renderWithProviders(<SpaceCreateForm />);

    fireEvent.change(screen.getByLabelText(/name/i), {target: {value: 'Carvago'}});
    fireEvent.change(prefixField(), {target: {value: '1X'}});
    fireEvent.click(screen.getByRole('button', {name: /create space/i}));

    expect(
      screen.getAllByText('Use 2–10 letters or digits, starting with a letter.').length
    ).toBeGreaterThan(0);
    expect(calls.filter((call) => call.method === 'POST')).toHaveLength(0);
  });

  it('creates the space', async () => {
    const {calls} = mockApi({
      'GET /spaces/prefix-availability?prefix=CRV': {body: {prefix: 'CRV', available: true}},
      'POST /spaces': {
        status: 201,
        body: {
          id: 3,
          name: 'Carvago',
          prefix: 'CRV',
          todoCount: 0,
          openTodoCount: 0,
          createdAt: '2026-12-10T10:00:00+00:00',
        },
      },
      'GET /spaces': {body: []},
    });
    renderWithProviders(<SpaceCreateForm />);

    fireEvent.change(screen.getByLabelText(/name/i), {target: {value: 'Carvago'}});
    fireEvent.change(prefixField(), {target: {value: 'CRV'}});
    fireEvent.click(screen.getByRole('button', {name: /create space/i}));

    expect(await screen.findByText('Space Carvago (CRV) created')).toBeInTheDocument();
    expect(calls).toContainEqual(
      expect.objectContaining({
        method: 'POST',
        path: '/spaces',
        body: {name: 'Carvago', prefix: 'CRV'},
      })
    );
    expect(prefixField()).toHaveValue('');
  });
});
