import {usePageTitle} from '../../hooks/usePageTitle';
import {useTranslation} from 'react-i18next';
import {useRegisterMutation} from '../../api/authApi';
import {toaster} from '../../components/ui';
import {AuthSwitchLink} from './AuthSwitchLink';
import {CredentialsForm} from './CredentialsForm';
import {useSignedIn} from './useSignedIn';

export function RegisterPage() {
  const {t} = useTranslation();
  usePageTitle(t('auth.register.pageTitle'));
  const [register, {isLoading, error}] = useRegisterMutation();
  const signedIn = useSignedIn();

  return (
    <>
      <CredentialsForm
        mode="register"
        title={t('auth.register.title')}
        intro={t('auth.register.intro')}
        submitLabel={t('auth.register.submit')}
        isSubmitting={isLoading}
        error={error}
        onSubmit={(credentials) =>
          register(credentials)
            .unwrap()
            .then((user) => {
              signedIn(user);
              toaster.create({
                type: 'success',
                title: t('auth.register.welcome', {username: user.username}),
              });
            })
            .catch(() => undefined)
        }
        footer={
          <AuthSwitchLink
            question={t('auth.register.haveAccount')}
            label={t('auth.login.submit')}
            to="/login"
          />
        }
      />
    </>
  );
}
