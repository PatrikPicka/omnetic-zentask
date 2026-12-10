import {Link as ChakraLink} from '@chakra-ui/react';
import {Link} from 'react-router';

/** "Already have an account? Log in" — the link under the auth cards. */
export function AuthSwitchLink({
  question,
  label,
  to,
}: {
  question: string;
  label: string;
  to: string;
}) {
  return (
    <>
      {question}{' '}
      <ChakraLink asChild color="fill.brand" fontWeight="text.alternative">
        <Link to={to}>{label}</Link>
      </ChakraLink>
    </>
  );
}
