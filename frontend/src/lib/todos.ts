import type {Todo} from '../api/types';

/** The list page shows open todos under "To-do" and finished ones under "Completed", each oldest first. */
export function splitTodos(todos: readonly Todo[]): {open: Todo[]; completed: Todo[]} {
  const byCreation = [...todos].sort(
    (a, b) => a.createdAt.localeCompare(b.createdAt) || a.id - b.id
  );

  return {
    open: byCreation.filter((todo) => !todo.completed),
    completed: byCreation.filter((todo) => todo.completed),
  };
}

/** The same todo with the completion flipped — used for optimistic updates before the API answers. */
export function withCompleted(todo: Todo, completed: boolean, now = new Date()): Todo {
  return {
    ...todo,
    completed,
    completedAt: completed ? (todo.completedAt ?? now.toISOString()) : null,
  };
}
