import {usePageTitle} from '../../hooks/usePageTitle';
import {
  Box,
  Flex,
  Heading,
  Link as ChakraLink,
  NativeSelect,
  Skeleton,
  Stack,
  Text,
} from '@chakra-ui/react';
import {useTranslation} from 'react-i18next';
import {Link, useNavigate, useParams} from 'react-router';
import {useGetDocumentQuery, useListDocumentsQuery} from '../../api/documentsApi';
import {Card, QueryState} from '../../components/ui';
import {isNotFound} from '../../lib/errors';
import {MarkdownContent} from './MarkdownContent';

/** Developer documentation: the Markdown files of the repository's _documents folder, plus the API reference. */
export function DocsPage() {
  const {t} = useTranslation();
  const navigate = useNavigate();
  const slug = (useParams().slug ?? 'readme').toLowerCase();
  const documents = useListDocumentsQuery();
  const document = useGetDocumentQuery(slug);
  usePageTitle(document.data ? `${document.data.title} · ${t('docs.title')}` : t('docs.title'));

  return (
    <Flex gap="6" align="flex-start" direction={{base: 'column', md: 'row'}}>
      <Card
        as="nav"
        aria-label={t('docs.title')}
        w={{base: 'full', md: '64'}}
        flexShrink={0}
        position={{md: 'sticky'}}
        top="4"
        p="4"
      >
        <Text
          fontSize="xs"
          fontWeight="heading.2"
          color="text.tertiary"
          textTransform="uppercase"
          letterSpacing="0.06em"
          mb="2"
          px="2"
        >
          {t('docs.title')}
        </Text>
        <QueryState
          data={documents.data}
          isLoading={documents.isLoading}
          error={documents.error}
          onRetry={documents.refetch}
          loading={
            <Stack gap="2" px="2">
              {[0, 1, 2, 3].map((row) => (
                <Skeleton key={row} h="4" />
              ))}
            </Stack>
          }
        >
          {(list) => (
            <>
              <Box display={{base: 'block', md: 'none'}}>
                <NativeSelect.Root size="sm">
                  <NativeSelect.Field
                    value={slug}
                    onChange={(event) => navigate(`/docs/${event.target.value}`)}
                    aria-label={t('docs.choose')}
                  >
                    {list.map((doc) => (
                      <option key={doc.slug} value={doc.slug}>
                        {doc.title}
                      </option>
                    ))}
                  </NativeSelect.Field>
                  <NativeSelect.Indicator />
                </NativeSelect.Root>
              </Box>
              <Stack as="ul" gap="0.5" display={{base: 'none', md: 'flex'}}>
                {list.map((doc) => (
                  <Box as="li" key={doc.slug} listStyleType="none">
                    <ChakraLink
                      asChild
                      display="block"
                      px="2"
                      py="1.5"
                      rounded="md"
                      fontSize="text.small"
                      textDecoration="none"
                      color={doc.slug === slug ? 'fill.brand' : 'text.primary'}
                      fontWeight={doc.slug === slug ? 'text.alternative' : 'text.base'}
                      bg={doc.slug === slug ? 'brand.subtle' : undefined}
                      _hover={{bg: doc.slug === slug ? 'brand.subtle' : 'fill.gray'}}
                    >
                      <Link
                        to={`/docs/${doc.slug}`}
                        aria-current={doc.slug === slug ? 'page' : undefined}
                      >
                        {doc.title}
                      </Link>
                    </ChakraLink>
                  </Box>
                ))}
              </Stack>
            </>
          )}
        </QueryState>

        <Box borderTopWidth="1px" borderColor="fill.grayHover" mt="3" pt="3" px="2">
          <Text
            fontSize="xs"
            fontWeight="heading.2"
            color="text.tertiary"
            textTransform="uppercase"
            letterSpacing="0.06em"
            mb="2"
          >
            {t('docs.api')}
          </Text>
          <Stack gap="1" fontSize="text.small">
            <ChakraLink href="/api/docs" target="_blank" rel="noreferrer" color="fill.brand">
              {t('docs.swagger')} ↗
            </ChakraLink>
            <ChakraLink
              href="/api/openapi.yaml"
              target="_blank"
              rel="noreferrer"
              color="fill.brand"
            >
              {t('docs.schema')} ↗
            </ChakraLink>
          </Stack>
        </Box>
      </Card>

      <Card flex="1" minW="0" w="full" p={{base: '5', md: '8'}}>
        {isNotFound(document.error) ? (
          <Stack gap="2">
            <Heading as="h1" fontSize="heading.3">
              {t('docs.notFound')}
            </Heading>
            <ChakraLink asChild color="fill.brand">
              <Link to="/docs">{t('docs.backToIndex')}</Link>
            </ChakraLink>
          </Stack>
        ) : (
          <QueryState
            data={document.data}
            isLoading={document.isLoading}
            error={document.error}
            onRetry={document.refetch}
            loading={
              <Stack gap="3">
                <Skeleton h="8" w="50%" />
                {[0, 1, 2, 3, 4].map((row) => (
                  <Skeleton key={row} h="4" w={`${95 - row * 8}%`} />
                ))}
              </Stack>
            }
          >
            {(doc) => <MarkdownContent html={doc.html} />}
          </QueryState>
        )}
      </Card>
    </Flex>
  );
}
