import {Box, Flex, Input, Text} from '@chakra-ui/react';
import {type FormEvent, useState} from 'react';
import {useTranslation} from 'react-i18next';
import {Link} from 'react-router';
import {useDeleteSpaceMutation, useRenameSpaceMutation} from '../../api/spacesApi';
import type {Space} from '../../api/types';
import {DeleteIcon, EditIcon} from '../../components/icons';
import {Button, ConfirmDialog, QuickActionsMenu, toaster} from '../../components/ui';
import {getErrorMessage} from '../../lib/errors';

export function SpaceRow({space, canDelete}: {space: Space; canDelete: boolean}) {
  const {t} = useTranslation();
  const [editing, setEditing] = useState(false);
  const [name, setName] = useState(space.name);
  const [confirmDelete, setConfirmDelete] = useState(false);
  const [renameSpace, {isLoading: isRenaming}] = useRenameSpaceMutation();
  const [deleteSpace, {isLoading: isDeleting}] = useDeleteSpaceMutation();

  const rename = async (event: FormEvent) => {
    event.preventDefault();
    if (!name.trim()) {
      return;
    }

    try {
      await renameSpace({id: space.id, name: name.trim()}).unwrap();
      setEditing(false);
    } catch (error) {
      toaster.create({
        type: 'error',
        title: t('spaces.renameFailed'),
        description: getErrorMessage(error as never),
      });
    }
  };

  const remove = async () => {
    try {
      await deleteSpace(space.id).unwrap();
      toaster.create({type: 'success', title: t('spaces.deleted', {name: space.name})});
    } catch (error) {
      toaster.create({
        type: 'error',
        title: t('spaces.deleteFailed'),
        description: getErrorMessage(error as never),
      });
      setConfirmDelete(false);
    }
  };

  return (
    <Flex
      as="li"
      listStyleType="none"
      align="center"
      gap="3"
      py="3"
      borderBottomWidth="1px"
      borderColor="fill.grayHover"
    >
      <Box
        fontFamily="mono"
        fontSize="xs"
        fontWeight="semibold"
        color="fill.brand"
        bg="brand.subtle"
        rounded="md"
        px="2"
        py="1"
        minW="14"
        textAlign="center"
      >
        {space.prefix}
      </Box>

      {editing ? (
        <Flex as="form" onSubmit={rename} flex="1" gap="2" align="center">
          <Input
            aria-label={t('spaces.name')}
            autoFocus
            size="sm"
            maxLength={80}
            value={name}
            onChange={(event) => setName(event.target.value)}
            onKeyDown={(event) => event.key === 'Escape' && setEditing(false)}
            borderColor="border.gray"
            rounded="sm"
          />
          <Button type="submit" h="8" loading={isRenaming}>
            {t('common.save')}
          </Button>
          <Button type="button" variant="secondary" h="8" onClick={() => setEditing(false)}>
            {t('common.cancel')}
          </Button>
        </Flex>
      ) : (
        <Box flex="1" minW="0">
          <Link to={`/?space=${space.id}`}>
            <Text
              fontSize="text.small"
              fontWeight="text.alternative"
              overflowWrap="anywhere"
              _hover={{color: 'fill.brand'}}
            >
              {space.name}
            </Text>
          </Link>
          <Text fontSize="xs" color="text.tertiary">
            {t('spaces.counts', {open: space.openTodoCount, total: space.todoCount})}
          </Text>
        </Box>
      )}

      {!editing && (
        <QuickActionsMenu
          label={t('spaces.actionsFor', {name: space.name})}
          actions={[
            {
              value: 'rename',
              label: t('spaces.rename'),
              icon: <EditIcon />,
              onSelect: () => {
                setName(space.name);
                setEditing(true);
              },
            },
            ...(canDelete
              ? [
                  {
                    value: 'delete',
                    label: t('spaces.delete'),
                    icon: <DeleteIcon />,
                    danger: true,
                    onSelect: () => setConfirmDelete(true),
                  },
                ]
              : []),
          ]}
        />
      )}

      <ConfirmDialog
        open={confirmDelete}
        title={t('spaces.deleteTitle', {name: space.name})}
        description={t('spaces.deleteDescription', {count: space.todoCount, prefix: space.prefix})}
        confirmLabel={t('spaces.delete')}
        loading={isDeleting}
        onConfirm={remove}
        onClose={() => setConfirmDelete(false)}
      />
    </Flex>
  );
}
