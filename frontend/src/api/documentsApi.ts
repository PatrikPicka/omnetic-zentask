import {baseApi} from './baseApi';
import type {Document, DocumentSummary} from './types';

export const documentsApi = baseApi.injectEndpoints({
  endpoints: (build) => ({
    listDocuments: build.query<DocumentSummary[], void>({
      query: () => '/documents',
      providesTags: [{type: 'Document', id: 'LIST'}],
    }),
    getDocument: build.query<Document, string>({
      query: (slug) => `/documents/${encodeURIComponent(slug)}`,
      providesTags: (_result, _error, slug) => [{type: 'Document', id: slug}],
    }),
  }),
});

export const {useListDocumentsQuery, useGetDocumentQuery} = documentsApi;
