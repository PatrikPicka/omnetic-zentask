import {Box} from '@chakra-ui/react';
import type {MouseEvent} from 'react';
import {useNavigate} from 'react-router';
import {resolveDocLink} from '../../lib/docs';

/**
 * HTML rendered by the API from the repository's own Markdown (league/commonmark with raw HTML escaped and unsafe
 * links removed), so it is safe to insert. Links between the documents stay inside the SPA.
 */
export function MarkdownContent({html}: {html: string}) {
  const navigate = useNavigate();

  const handleClick = (event: MouseEvent<HTMLDivElement>) => {
    const anchor = (event.target as HTMLElement).closest('a');
    const route = anchor ? resolveDocLink(anchor.getAttribute('href') ?? '') : null;

    if (route && !event.metaKey && !event.ctrlKey) {
      event.preventDefault();
      navigate(route);
    }
  };

  return (
    <Box
      onClick={handleClick}
      fontSize="text.small"
      lineHeight="1.7"
      color="text.primary"
      overflowWrap="anywhere"
      css={{
        '& h1': {fontSize: 'heading.2', fontWeight: 'heading.1', mb: '4', lineHeight: '1.3'},
        '& h2': {
          fontSize: 'heading.3',
          fontWeight: 'heading.2',
          mt: '8',
          mb: '3',
          pb: '2',
          borderBottomWidth: '1px',
          borderColor: 'fill.grayHover',
        },
        '& h3': {fontSize: 'text.base', fontWeight: 'heading.2', mt: '6', mb: '2'},
        '& p, & ul, & ol, & table, & pre, & blockquote': {mb: '4'},
        '& ul, & ol': {pl: '6'},
        '& ul': {listStyleType: 'disc'},
        '& ol': {listStyleType: 'decimal'},
        '& li': {mb: '1'},
        '& a': {
          color: 'fill.brand',
          fontWeight: 'text.alternative',
          _hover: {textDecoration: 'underline'},
        },
        '& code': {
          fontFamily: 'mono',
          fontSize: '0.9em',
          bg: 'fill.gray',
          px: '1',
          py: '0.5',
          rounded: 'sm',
        },
        '& pre': {
          bg: 'fill.darkBlue',
          color: 'text.white',
          p: '4',
          rounded: 'lg',
          overflowX: 'auto',
          fontSize: 'xs',
          lineHeight: '1.6',
        },
        '& pre code': {bg: 'transparent', p: '0', color: 'inherit'},
        '& table': {w: 'full', borderCollapse: 'collapse', display: 'block', overflowX: 'auto'},
        '& th, & td': {
          borderWidth: '1px',
          borderColor: 'border.gray',
          px: '3',
          py: '2',
          textAlign: 'left',
          verticalAlign: 'top',
        },
        '& th': {bg: 'fill.gray', fontWeight: 'heading.2'},
        '& blockquote': {
          borderLeftWidth: '3px',
          borderColor: 'fill.brand',
          pl: '4',
          color: 'text.secondary',
        },
        '& hr': {my: '6', borderColor: 'fill.grayHover'},
      }}
      dangerouslySetInnerHTML={{__html: html}}
    />
  );
}
