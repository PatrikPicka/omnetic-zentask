import {baseApi} from './baseApi';
import type {PrefixAvailability, Space, SpaceCreate} from './types';

export const spacesApi = baseApi.injectEndpoints({
  endpoints: (build) => ({
    listSpaces: build.query<Space[], void>({
      query: () => '/spaces',
      providesTags: (spaces = []) => [
        {type: 'Space', id: 'LIST'},
        ...spaces.map((space) => ({type: 'Space' as const, id: space.id})),
      ],
    }),
    checkPrefix: build.query<PrefixAvailability, string>({
      query: (prefix) => ({url: '/spaces/prefix-availability', params: {prefix}}),
      providesTags: [{type: 'Space', id: 'PREFIXES'}],
    }),
    createSpace: build.mutation<Space, SpaceCreate>({
      query: (body) => ({url: '/spaces', method: 'POST', body}),
      invalidatesTags: [
        {type: 'Space', id: 'LIST'},
        {type: 'Space', id: 'PREFIXES'},
      ],
    }),
    renameSpace: build.mutation<Space, {id: number; name: string}>({
      query: ({id, name}) => ({url: `/spaces/${id}`, method: 'PATCH', body: {name}}),
      // Todos show the space name.
      invalidatesTags: (_result, _error, {id}) => [
        {type: 'Space', id},
        {type: 'Todo', id: 'LIST'},
      ],
    }),
    deleteSpace: build.mutation<void, number>({
      query: (id) => ({url: `/spaces/${id}`, method: 'DELETE'}),
      invalidatesTags: [
        {type: 'Space', id: 'LIST'},
        {type: 'Todo', id: 'LIST'},
      ],
    }),
  }),
});

export const {
  useListSpacesQuery,
  useCheckPrefixQuery,
  useCreateSpaceMutation,
  useRenameSpaceMutation,
  useDeleteSpaceMutation,
} = spacesApi;
