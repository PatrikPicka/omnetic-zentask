import {Box, HStack, Skeleton} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link} from 'react-router';
import type {Space} from '../../api/types';
import {AddIcon} from '../../components/icons';

interface SpaceFilterProps {
  spaces: Space[] | undefined;
  selectedId: number | undefined;
  onSelect: (spaceId: number | undefined) => void;
}

function Chip({
  active,
  onClick,
  children,
}: {
  active: boolean;
  onClick: () => void;
  children: React.ReactNode;
}) {
  return (
    <Box
      as="button"
      onClick={onClick}
      aria-pressed={active}
      display="inline-flex"
      alignItems="center"
      gap="1.5"
      px="3"
      h="8"
      rounded="button"
      fontSize="text.small"
      fontWeight="text.alternative"
      whiteSpace="nowrap"
      cursor="pointer"
      transition="all 0.15s ease"
      bg={active ? 'fill.darkBlue' : 'fill.gray'}
      color={active ? 'text.white' : 'text.primary'}
      _hover={{bg: active ? 'fill.darkBlue' : 'fill.grayHover'}}
      _focusVisible={{outline: '2px solid', outlineColor: 'border.brand', outlineOffset: '2px'}}
    >
      {children}
    </Box>
  );
}

/** "All" plus one chip per space with its open-todo count; scrolls sideways on small screens. */
export function SpaceFilter({spaces, selectedId, onSelect}: SpaceFilterProps) {
  const {t} = useTranslation();

  if (!spaces) {
    return (
      <HStack gap="2" mb="2">
        <Skeleton h="8" w="16" rounded="button" />
        <Skeleton h="8" w="28" rounded="button" />
      </HStack>
    );
  }

  return (
    <HStack
      as="nav"
      aria-label={t('spaces.filter')}
      gap="2"
      overflowX="auto"
      pb="1"
      mb="1"
      css={{scrollbarWidth: 'thin'}}
    >
      <Chip active={selectedId === undefined} onClick={() => onSelect(undefined)}>
        {t('spaces.all')}
      </Chip>
      {spaces.map((space) => (
        <Chip key={space.id} active={space.id === selectedId} onClick={() => onSelect(space.id)}>
          {space.name}
          <Box
            as="span"
            fontFamily="mono"
            fontSize="11px"
            fontWeight="semibold"
            minW="5"
            px="1.5"
            py="0.5"
            rounded="full"
            bg={space.id === selectedId ? 'whiteAlpha.300' : 'fill.white'}
            color={space.id === selectedId ? 'text.white' : 'text.secondary'}
          >
            {space.openTodoCount}
          </Box>
        </Chip>
      ))}
      <Box
        asChild
        display="inline-flex"
        alignItems="center"
        gap="1"
        px="3"
        h="8"
        rounded="button"
        fontSize="text.small"
        color="fill.brand"
        fontWeight="text.alternative"
        whiteSpace="nowrap"
        _hover={{bg: 'brand.subtle'}}
      >
        <Link to="/spaces">
          <AddIcon /> {t('spaces.manage')}
        </Link>
      </Box>
    </HStack>
  );
}
