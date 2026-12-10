import type {Space, Todo, User} from '../api/types';

export const user: User = {id: 1, username: 'anette.black', createdAt: '2026-12-01T10:00:00+00:00'};

export function makeSpace(overrides: Partial<Space> = {}): Space {
  return {
    id: 1,
    name: 'Zentask',
    prefix: 'ZEN',
    todoCount: 0,
    openTodoCount: 0,
    createdAt: '2026-12-01T10:00:00+00:00',
    ...overrides,
  };
}

export function makeTodo(overrides: Partial<Todo> = {}): Todo {
  const number = overrides.number ?? 1;

  return {
    id: number,
    key: `ZEN-${String(number).padStart(5, '0')}`,
    number,
    title: `Task ${number}`,
    description: null,
    completed: false,
    completedAt: null,
    space: {id: 1, name: 'Zentask', prefix: 'ZEN'},
    createdAt: '2026-12-01T10:00:00+00:00',
    updatedAt: '2026-12-01T10:00:00+00:00',
    ...overrides,
  };
}
