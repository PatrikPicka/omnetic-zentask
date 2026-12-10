import {Box, type BoxProps} from '@chakra-ui/react';

/** White rounded surface — every screen of the prototype sits on one. */
export function Card(props: BoxProps) {
  return <Box bg="fill.white" rounded="2xl" p={{base: '4', sm: '6'}} shadow="card" {...props} />;
}
