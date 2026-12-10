import {IconButton} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link} from 'react-router';
import {BackwardsIcon} from '../icons';

export function BackButton({to}: {to: string}) {
  const {t} = useTranslation();

  return (
    <IconButton
      asChild
      aria-label={t('common.back')}
      rounded="full"
      size="xs"
      minW="7"
      h="7"
      bg="fill.gray"
      color="text.primary"
      _hover={{bg: 'fill.grayHover'}}
      flexShrink={0}
    >
      <Link to={to}>
        <BackwardsIcon />
      </Link>
    </IconButton>
  );
}
