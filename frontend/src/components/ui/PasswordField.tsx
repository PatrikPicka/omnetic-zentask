import {IconButton} from '@chakra-ui/react';
import {useState} from 'react';
import {useTranslation} from 'react-i18next';
import {HideIcon, ShowIcon} from '../icons';
import {TextField, type TextFieldProps} from './TextField';

/** Text field with the prototype's eye button to show the password. */
export function PasswordField(props: Omit<TextFieldProps, 'type' | 'endElement'>) {
  const {t} = useTranslation();
  const [visible, setVisible] = useState(false);

  return (
    <TextField
      type={visible ? 'text' : 'password'}
      endElement={
        <IconButton
          variant="ghost"
          size="sm"
          color="text.primary"
          aria-label={visible ? t('auth.hidePassword') : t('auth.showPassword')}
          aria-pressed={visible}
          onClick={() => setVisible((value) => !value)}
        >
          {visible ? <HideIcon /> : <ShowIcon />}
        </IconButton>
      }
      {...props}
    />
  );
}
