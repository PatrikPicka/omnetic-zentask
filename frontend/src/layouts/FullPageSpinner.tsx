import {Center, Spinner} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';

export function FullPageSpinner() {
  const {t} = useTranslation();

  return (
    <Center minH="60dvh" aria-busy="true">
      <Spinner color="fill.brand" size="lg" aria-label={t('common.loading')} />
    </Center>
  );
}
