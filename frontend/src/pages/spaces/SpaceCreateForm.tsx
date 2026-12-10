import {Box, Flex, Heading, Text} from '@chakra-ui/react';
import {type FormEvent, useState} from 'react';
import {useTranslation} from 'react-i18next';
import {useCheckPrefixQuery, useCreateSpaceMutation} from '../../api/spacesApi';
import {AddIcon} from '../../components/icons';
import {Button, ErrorAlert, TextField, toaster} from '../../components/ui';
import {useDebouncedValue} from '../../hooks/useDebouncedValue';
import {getErrorMessage, getFieldErrors} from '../../lib/errors';
import {isValidPrefix, normalizePrefix, previewKey, suggestPrefix} from '../../lib/prefix';

/** Live feedback under the prefix field: the first key, and whether the prefix is still free. */
function PrefixStatus({prefix}: {prefix: string}) {
  const {t} = useTranslation();
  const debounced = useDebouncedValue(normalizePrefix(prefix));
  const valid = isValidPrefix(debounced);
  const {data, isFetching} = useCheckPrefixQuery(debounced, {skip: !valid});

  if (!prefix.trim()) {
    return <>{t('spaces.prefixHelp')}</>;
  }

  if (!isValidPrefix(prefix)) {
    return <>{t('spaces.prefixFormat')}</>;
  }

  if (isFetching || !data || data.prefix !== normalizePrefix(prefix)) {
    return <>{t('spaces.prefixChecking', {key: previewKey(prefix)})}</>;
  }

  return data.available ? (
    <Box as="span" color="green.700">
      {t('spaces.prefixAvailable', {key: previewKey(prefix)})}
    </Box>
  ) : (
    <Box as="span" color="text.danger">
      {t('spaces.prefixTaken', {prefix: data.prefix})}
    </Box>
  );
}

export function SpaceCreateForm() {
  const {t} = useTranslation();
  const [name, setName] = useState('');
  const [prefix, setPrefix] = useState('');
  // The prefix follows the name until the user types one.
  const [prefixTouched, setPrefixTouched] = useState(false);
  const [submitted, setSubmitted] = useState(false);
  const [createSpace, {isLoading, error, reset}] = useCreateSpaceMutation();

  const serverErrors = getFieldErrors(error);
  const generalError =
    error && Object.keys(serverErrors).length === 0 ? getErrorMessage(error) : null;
  const nameError = submitted && !name.trim() ? t('form.mandatory') : serverErrors.name;
  const prefixError =
    submitted && !prefix.trim()
      ? t('form.mandatory')
      : submitted && !isValidPrefix(prefix)
        ? t('spaces.prefixFormat')
        : serverErrors.prefix;

  const handleSubmit = async (event: FormEvent) => {
    event.preventDefault();
    setSubmitted(true);

    if (!name.trim() || !isValidPrefix(prefix)) {
      return;
    }

    try {
      const space = await createSpace({
        name: name.trim(),
        prefix: normalizePrefix(prefix),
      }).unwrap();
      toaster.create({
        type: 'success',
        title: t('spaces.created', {name: space.name, prefix: space.prefix}),
      });
      setName('');
      setPrefix('');
      setPrefixTouched(false);
      setSubmitted(false);
      reset();
    } catch {
      // Shown next to the fields from the mutation state.
    }
  };

  return (
    <Box asChild bg="fill.gray" rounded="xl" p={{base: '4', sm: '5'}} mb="6">
      <form onSubmit={handleSubmit} noValidate>
        <Heading as="h2" fontSize="text.base" fontWeight="heading.2" mb="4">
          {t('spaces.newTitle')}
        </Heading>
        <Flex gap="4" direction={{base: 'column', sm: 'row'}}>
          <Box flex="2">
            <TextField
              label={t('spaces.name')}
              required
              maxLength={80}
              placeholder="Omnetic"
              value={name}
              onChange={(event) => {
                setName(event.target.value);
                if (!prefixTouched) {
                  setPrefix(suggestPrefix(event.target.value));
                }
              }}
              error={nameError}
            />
          </Box>
          <Box flex="1">
            <TextField
              label={t('spaces.prefix')}
              required
              maxLength={10}
              placeholder="OMN"
              fontFamily="mono"
              textTransform="uppercase"
              autoCapitalize="characters"
              spellCheck={false}
              value={prefix}
              onChange={(event) => {
                setPrefix(event.target.value.toUpperCase());
                setPrefixTouched(true);
              }}
              error={prefixError}
              helper={<PrefixStatus prefix={prefix} />}
            />
          </Box>
        </Flex>
        {generalError && (
          <Box mb="4">
            <ErrorAlert title={generalError} />
          </Box>
        )}
        <Flex justify="space-between" align="center" gap="3" wrap="wrap">
          <Text fontSize="xs" color="text.tertiary" maxW="md">
            {t('spaces.prefixForever')}
          </Text>
          <Button type="submit" loading={isLoading}>
            {t('spaces.create')} <AddIcon />
          </Button>
        </Flex>
      </form>
    </Box>
  );
}
