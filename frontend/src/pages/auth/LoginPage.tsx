import {usePageTitle} from '../../hooks/usePageTitle';
import {useTranslation} from 'react-i18next';
import {useLoginMutation} from '../../api/authApi';
import {AuthSwitchLink} from './AuthSwitchLink';
import {CredentialsForm} from './CredentialsForm';
import {useSignedIn} from './useSignedIn';

export function LoginPage() {
  const {t} = useTranslation();
  usePageTitle(t('auth.login.pageTitle'));
  const [login, {isLoading, error}] = useLoginMutation();
  const signedIn = useSignedIn();

  return (
    <>
      <CredentialsForm
        mode="login"
        title={t('auth.login.title')}
        intro={t('auth.login.intro')}
        submitLabel={t('auth.login.submit')}
        isSubmitting={isLoading}
        error={error}
        onSubmit={(credentials) =>
          login(credentials)
            .unwrap()
            .then(signedIn)
            // The error is in the mutation state and shown by the form.
            .catch(() => undefined)
        }
        footer={
          <AuthSwitchLink
            question={t('auth.login.noAccount')}
            label={t('auth.register.submit')}
            to="/register"
          />
        }
      />
    </>
  );
}
