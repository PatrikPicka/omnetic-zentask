import {screen} from '@testing-library/react';
import {renderWithProviders} from '../../test/render';
import {Button} from './Button';

describe('Button', () => {
  it('is a plain button by default, so it never submits a form by accident', () => {
    renderWithProviders(<Button>Cancel</Button>);

    expect(screen.getByRole('button', {name: 'Cancel'})).toHaveAttribute('type', 'button');
  });

  it('keeps an explicit submit type', () => {
    renderWithProviders(<Button type="submit">Save</Button>);

    expect(screen.getByRole('button', {name: 'Save'})).toHaveAttribute('type', 'submit');
  });

  it('renders a link without a button type when used asChild', () => {
    renderWithProviders(
      <Button asChild>
        <a href="/todos/new">Add task</a>
      </Button>
    );

    expect(screen.getByRole('link', {name: 'Add task'})).not.toHaveAttribute('type');
  });
});
