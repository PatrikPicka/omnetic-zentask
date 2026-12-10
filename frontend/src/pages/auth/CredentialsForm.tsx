import {Box, Heading, Text} from '@chakra-ui/react';
import {type FormEvent, type ReactNode, useState} from 'react';
import {useTranslation} from 'react-i18next';
import type {Credentials} from '../../api/types';
import {Button, Card, ErrorAlert, PasswordField, TextField} from '../../components/ui';
import {ForwardIcon} from '../../components/icons';
import {getFieldErrors, getErrorMessage, type RequestError} from '../../lib/errors';

interface CredentialsFormProps {
  mode: 'login' | 'register';
  title: string;
  intro: string;
  submitLabel: string;
  footer: ReactNode;
  isSubmitting: boolean;
  error: RequestError;
  onSubmit: (credentials: Credentials) => void;
}

/** The shared card of the login and registration pages (same fields, like the prototype). */
export function CredentialsForm({
  mode,
  title,
  intro,
  submitLabel,
  footer,
  isSubmitting,
  error,
  onSubmit,
}: CredentialsFormProps) {
  const {t} = useTranslation();
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [submitted, setSubmitted] = useState(false);

  const serverErrors = getFieldErrors(error);
  const mandatory = t('form.mandatory');
  const usernameError = submitted && !username.trim() ? mandatory : serverErrors.username;
  const passwordError = submitted && !password ? mandatory : serverErrors.password;
  // Field errors are shown next to the fields; anything else (wrong password, server down) above the button.
  const generalError =
    error && Object.keys(serverErrors).length === 0 ? getErrorMessage(error) : null;

  const handleSubmit = (event: FormEvent) => {
    event.preventDefault();
    setSubmitted(true);

    if (username.trim() && password) {
      onSubmit({username: username.trim(), password});
    }
  };

  return (
    <Card>
      <Heading as="h1" fontSize="heading.3" fontWeight="heading.1">
        {title}
      </Heading>
      <Text fontSize="text.small" color="text.secondary" mt="2" mb="6">
        {intro}
      </Text>

      <form onSubmit={handleSubmit} noValidate>
        <TextField
          label={t('auth.username')}
          required
          autoComplete="username"
          autoCapitalize="none"
          spellCheck={false}
          value={username}
          onChange={(event) => setUsername(event.target.value)}
          error={usernameError}
          helper={mode === 'register' ? t('auth.usernameHelp') : undefined}
        />
        <PasswordField
          label={t('auth.password')}
          required
          autoComplete={mode === 'login' ? 'current-password' : 'new-password'}
          value={password}
          onChange={(event) => setPassword(event.target.value)}
          error={passwordError}
          helper={mode === 'register' ? t('auth.passwordHelp') : undefined}
        />

        {generalError && (
          <Box mb="4">
            <ErrorAlert title={generalError} />
          </Box>
        )}

        <Button type="submit" w="full" loading={isSubmitting}>
          {submitLabel} <ForwardIcon />
        </Button>
      </form>

      <Text textAlign="center" fontSize="text.small" color="text.secondary" mt="4">
        {footer}
      </Text>
    </Card>
  );
}
