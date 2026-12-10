import {useDispatch} from 'react-redux';
import type {AppDispatch} from '../store';

/** useDispatch that also accepts RTK Query thunks (upsertQueryData, …). */
export const useAppDispatch = useDispatch.withTypes<AppDispatch>();
