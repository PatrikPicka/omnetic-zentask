import type {Todo} from '../api/types';
import {splitTodos, withCompleted} from './todos';

const todo = (id: number, completed: boolean, createdAt: string): Todo => ({
  id,
  key: `ZEN-0000${id}`,
  number: id,
  title: `Todo ${id}`,
  description: null,
  completed,
  completedAt: completed ? createdAt : null,
  space: {id: 1, name: 'Zentask', prefix: 'ZEN'},
  createdAt,
  updatedAt: createdAt,
});

describe('splitTodos', () => {
  it('separates open and completed todos, oldest first', () => {
    const todos = [
      todo(3, true, '2026-12-03T10:00:00+00:00'),
      todo(2, false, '2026-12-02T10:00:00+00:00'),
      todo(1, false, '2026-12-01T10:00:00+00:00'),
      todo(4, true, '2026-12-01T09:00:00+00:00'),
    ];

    const {open, completed} = splitTodos(todos);

    expect(open.map((t) => t.id)).toEqual([1, 2]);
    expect(completed.map((t) => t.id)).toEqual([4, 3]);
  });

  it('orders todos created in the same second by id', () => {
    const at = '2026-12-01T10:00:00+00:00';
    expect(splitTodos([todo(2, false, at), todo(1, false, at)]).open.map((t) => t.id)).toEqual([
      1, 2,
    ]);
  });

  it('does not mutate its input', () => {
    const todos = [todo(2, false, '2026-12-02'), todo(1, false, '2026-12-01')];
    splitTodos(todos);
    expect(todos.map((t) => t.id)).toEqual([2, 1]);
  });

  it('handles an empty list', () => {
    expect(splitTodos([])).toEqual({open: [], completed: []});
  });
});

describe('withCompleted', () => {
  const now = new Date('2026-12-10T12:00:00Z');

  it('completes with the current time', () => {
    expect(withCompleted(todo(1, false, '2026-12-01'), true, now)).toMatchObject({
      completed: true,
      completedAt: '2026-12-10T12:00:00.000Z',
    });
  });

  it('keeps the original completion time', () => {
    const done = todo(1, true, '2026-12-01T10:00:00+00:00');
    expect(withCompleted(done, true, now).completedAt).toBe('2026-12-01T10:00:00+00:00');
  });

  it('reopens', () => {
    expect(withCompleted(todo(1, true, '2026-12-01'), false, now)).toMatchObject({
      completed: false,
      completedAt: null,
    });
  });
});
