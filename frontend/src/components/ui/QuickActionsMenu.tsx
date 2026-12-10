import {IconButton, Menu, Portal} from '@chakra-ui/react';
import type {ReactNode} from 'react';
import {MoreIcon} from '../icons';

export interface QuickAction {
  value: string;
  label: ReactNode;
  icon?: ReactNode;
  danger?: boolean;
  onSelect: () => void;
}

/** The "⋮" button of a row revealing its actions (keyboard and screen-reader friendly, from Chakra's Menu). */
export function QuickActionsMenu({label, actions}: {label: string; actions: QuickAction[]}) {
  return (
    <Menu.Root
      positioning={{placement: 'bottom-end'}}
      onSelect={(details) => actions.find((action) => action.value === details.value)?.onSelect()}
    >
      <Menu.Trigger asChild>
        <IconButton
          aria-label={label}
          variant="ghost"
          size="sm"
          color="text.secondary"
          rounded="md"
          _hover={{bg: 'fill.gray'}}
        >
          <MoreIcon />
        </IconButton>
      </Menu.Trigger>
      <Portal>
        <Menu.Positioner>
          <Menu.Content minW="150px" rounded="lg" shadow="menu" p="1">
            {actions.map((action) => (
              <Menu.Item
                key={action.value}
                value={action.value}
                rounded="md"
                fontSize="text.small"
                color={action.danger ? 'text.danger' : 'text.primary'}
                _highlighted={{bg: 'fill.gray'}}
                cursor="pointer"
              >
                {action.icon}
                {action.label}
              </Menu.Item>
            ))}
          </Menu.Content>
        </Menu.Positioner>
      </Portal>
    </Menu.Root>
  );
}
