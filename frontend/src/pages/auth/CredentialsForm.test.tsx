import {fireEvent, screen} from '@testing-library/react';
import {renderWithProviders} from '../../test/render';
import {CredentialsForm} from './CredentialsForm';

function renderForm(props: Partial<Parameters<typeof CredentialsForm>[0]> = {}) {
  const onSubmit = jest.fn();
  renderWithProviders(
    <CredentialsForm
      mode="login"
      title="It’s good to have you back!"
      intro="Intro"
      submitLabel="Log in"
      footer={null}
      isSubmitting={false}
      error={undefined}
      onSubmit={onSubmit}
      {...props}
    />
  );

  return {onSubmit};
}

describe('CredentialsForm', () => {
  it('marks both fields as mandatory when submitted empty, without calling the API', () => {
    const {onSubmit} = renderForm();

    fireEvent.click(screen.getByRole('button', {name: /log in/i}));

    expect(screen.getAllByText('The field is mandatory')).toHaveLength(2);
    expect(onSubmit).not.toHaveBeenCalled();
  });

  it('submits the trimmed username with the password', () => {
    const {onSubmit} = renderForm();

    fireEvent.change(screen.getByLabelText(/username/i), {target: {value: '  anette.black '}});
    fireEvent.change(screen.getByLabelText(/^\*?\s*password/i), {
      target: {value: 'secret-password'},
    });
    fireEvent.click(screen.getByRole('button', {name: /log in/i}));

    expect(onSubmit).toHaveBeenCalledWith({username: 'anette.black', password: 'secret-password'});
  });

  it('shows a wrong-password answer above the button', () => {
    renderForm({
      error: {
        status: 401,
        data: {error: {code: 'invalid_credentials', message: 'Wrong username or password.'}},
      },
    });

    expect(screen.getByText('Wrong username or password.')).toBeInTheDocument();
  });

  it('puts validation errors from the API next to their fields', () => {
    renderForm({
      mode: 'register',
      submitLabel: 'Register',
      error: {
        status: 422,
        data: {
          error: {
            code: 'validation_failed',
            message: 'Invalid data.',
            violations: {username: 'This username is already taken.'},
          },
        },
      },
    });

    expect(screen.getByLabelText(/username/i)).toHaveAttribute('aria-invalid', 'true');
    expect(screen.getByText('This username is already taken.')).toBeInTheDocument();
    expect(screen.queryByText('Invalid data.')).not.toBeInTheDocument();
  });

  it('can reveal the password', () => {
    renderForm();
    const password = screen.getByLabelText(/^\*?\s*password/i);

    expect(password).toHaveAttribute('type', 'password');
    fireEvent.click(screen.getByRole('button', {name: 'Show password'}));
    expect(password).toHaveAttribute('type', 'text');
  });
});
