import {baseApi} from './baseApi';
import type {Credentials, User} from './types';

export const authApi = baseApi.injectEndpoints({
  endpoints: (build) => ({
    me: build.query<User, void>({
      query: () => '/auth/me',
      providesTags: ['Me'],
    }),
    login: build.mutation<User, Credentials>({
      query: (body) => ({url: '/auth/login', method: 'POST', body}),
    }),
    register: build.mutation<User, Credentials>({
      query: (body) => ({url: '/auth/register', method: 'POST', body}),
    }),
    logout: build.mutation<void, void>({
      query: () => ({url: '/auth/logout', method: 'POST'}),
    }),
  }),
});

export const {useMeQuery, useLoginMutation, useRegisterMutation, useLogoutMutation} = authApi;
