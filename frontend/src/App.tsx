import {Route, Routes} from 'react-router';
import {Toaster} from './components/ui';
import {AppLayout} from './layouts/AppLayout';
import {AuthLayout} from './layouts/AuthLayout';
import {PublicOnly, RequireAuth} from './layouts/RouteGuards';
import {LoginPage} from './pages/auth/LoginPage';
import {RegisterPage} from './pages/auth/RegisterPage';
import {DocsPage} from './pages/docs/DocsPage';
import {NotFoundPage} from './pages/NotFoundPage';
import {SpacesPage} from './pages/spaces/SpacesPage';
import {TodoCreatePage} from './pages/todos/TodoCreatePage';
import {TodoDetailPage} from './pages/todos/TodoDetailPage';
import {TodoEditPage} from './pages/todos/TodoEditPage';
import {TodoListPage} from './pages/todos/TodoListPage';

export function AppRoutes() {
  return (
    <Routes>
      <Route element={<PublicOnly />}>
        <Route element={<AuthLayout />}>
          <Route path="/login" element={<LoginPage />} />
          <Route path="/register" element={<RegisterPage />} />
        </Route>
      </Route>

      <Route element={<RequireAuth />}>
        <Route element={<AppLayout />}>
          <Route index element={<TodoListPage />} />
          <Route path="/todos/new" element={<TodoCreatePage />} />
          <Route path="/todos/:key" element={<TodoDetailPage />} />
          <Route path="/todos/:key/edit" element={<TodoEditPage />} />
          <Route path="/spaces" element={<SpacesPage />} />
        </Route>
      </Route>

      {/* Developer documentation is public: reviewers can read it without an account. */}
      <Route element={<AppLayout wide />}>
        <Route path="/docs" element={<DocsPage />} />
        <Route path="/docs/:slug" element={<DocsPage />} />
      </Route>

      <Route path="*" element={<NotFoundPage />} />
    </Routes>
  );
}

function App() {
  return (
    <>
      <AppRoutes />
      <Toaster />
    </>
  );
}

export default App;
