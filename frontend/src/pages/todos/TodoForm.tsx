import {Box, Field, Flex, Heading, NativeSelect} from '@chakra-ui/react';
import {type FormEvent, useState} from 'react';
import {useTranslation} from 'react-i18next';
import type {Space} from '../../api/types';
import {ForwardIcon} from '../../components/icons';
import {
  BackButton,
  Button,
  ErrorAlert,
  KeyBadge,
  TextAreaField,
  TextField,
} from '../../components/ui';
import {getErrorMessage, getFieldErrors, type RequestError} from '../../lib/errors';

export interface TodoFormValues {
  title: string;
  description: string;
  spaceId?: number;
}

interface TodoFormProps {
  heading: string;
  todoKey?: string;
  initialValues: TodoFormValues;
  /** Only when creating: the key depends on the space, so a todo never moves between spaces. */
  spaces?: Space[];
  backTo: string;
  cancelLabel: string;
  submitLabel: string;
  isSubmitting: boolean;
  error: RequestError;
  onCancel: () => void;
  onSubmit: (values: TodoFormValues) => void;
}

export function TodoForm(props: TodoFormProps) {
  const {
    heading,
    todoKey,
    initialValues,
    spaces,
    backTo,
    cancelLabel,
    submitLabel,
    isSubmitting,
    error,
    onCancel,
    onSubmit,
  } = props;
  const {t} = useTranslation();
  const [values, setValues] = useState(initialValues);
  const [submitted, setSubmitted] = useState(false);

  const serverErrors = getFieldErrors(error);
  const titleError = submitted && !values.title.trim() ? t('form.mandatory') : serverErrors.title;
  const generalError =
    error && Object.keys(serverErrors).length === 0 ? getErrorMessage(error) : null;

  const handleSubmit = (event: FormEvent) => {
    event.preventDefault();
    setSubmitted(true);

    if (values.title.trim()) {
      onSubmit({...values, title: values.title.trim(), description: values.description.trim()});
    }
  };

  return (
    <>
      <Flex align="center" gap="3" mb="6">
        <BackButton to={backTo} />
        <Heading
          as="h1"
          fontSize="heading.3"
          fontWeight="heading.1"
          overflowWrap="anywhere"
          minW="0"
        >
          {heading}
        </Heading>
        {todoKey && <KeyBadge>{todoKey}</KeyBadge>}
      </Flex>

      <form onSubmit={handleSubmit} noValidate>
        {spaces && spaces.length > 1 && (
          <Field.Root mb="4">
            <Field.Label fontSize="xs" fontWeight="normal" mb="0.5">
              {t('todo.form.space')}
            </Field.Label>
            <NativeSelect.Root>
              <NativeSelect.Field
                value={values.spaceId ?? ''}
                onChange={(event) => setValues({...values, spaceId: Number(event.target.value)})}
                bg="fill.white"
                borderColor="border.gray"
                rounded="sm"
                fontSize="text.small"
                h="10"
              >
                {spaces.map((space) => (
                  <option key={space.id} value={space.id}>
                    {space.name} ({space.prefix})
                  </option>
                ))}
              </NativeSelect.Field>
              <NativeSelect.Indicator />
            </NativeSelect.Root>
          </Field.Root>
        )}

        <TextField
          label={t('todo.form.title')}
          required
          autoFocus
          maxLength={255}
          value={values.title}
          onChange={(event) => setValues({...values, title: event.target.value})}
          error={titleError}
        />
        <TextAreaField
          label={t('todo.form.description')}
          maxLength={10000}
          value={values.description}
          onChange={(event) => setValues({...values, description: event.target.value})}
          error={serverErrors.description}
        />

        {generalError && (
          <Box mb="4">
            <ErrorAlert title={generalError} />
          </Box>
        )}

        <Flex
          justify="space-between"
          gap="3"
          mt="2"
          direction={{base: 'column-reverse', sm: 'row'}}
        >
          <Button type="button" variant="secondary" onClick={onCancel}>
            {cancelLabel}
          </Button>
          <Button type="submit" loading={isSubmitting}>
            {submitLabel} <ForwardIcon />
          </Button>
        </Flex>
      </form>
    </>
  );
}
