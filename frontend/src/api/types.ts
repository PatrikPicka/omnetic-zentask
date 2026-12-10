// Shapes of the Zentask API — the contract is api/openapi/openapi.yaml.

export interface User {
  id: number;
  username: string;
  createdAt: string;
}

export interface Credentials {
  username: string;
  password: string;
}

export interface Space {
  id: number;
  name: string;
  prefix: string;
  todoCount: number;
  openTodoCount: number;
  createdAt: string;
}

export interface SpaceReference {
  id: number;
  name: string;
  prefix: string;
}

export interface SpaceCreate {
  name: string;
  prefix: string;
}

export interface PrefixAvailability {
  prefix: string;
  valid: boolean;
  available: boolean;
}

export interface Todo {
  id: number;
  /** Jira-like key, e.g. OMN-00001 — the todo's address in URLs. */
  key: string;
  number: number;
  title: string;
  description: string | null;
  completed: boolean;
  completedAt: string | null;
  space: SpaceReference;
  createdAt: string;
  updatedAt: string;
}

export interface TodoCreate {
  title: string;
  description?: string | null;
  spaceId?: number | null;
}

export interface TodoUpdate {
  title?: string;
  description?: string | null;
  completed?: boolean;
}

export interface TodoListArgs {
  spaceId?: number;
}

export interface DocumentSummary {
  slug: string;
  title: string;
}

export interface Document extends DocumentSummary {
  markdown: string;
  html: string;
}

export interface ApiErrorBody {
  error: {
    code: string;
    message: string;
    violations?: Record<string, string>;
  };
}
