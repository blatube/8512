import {navigateTo, useNuxtApp, useRequestHeaders, useRuntimeConfig} from "#app";

interface ApiResponse<T> {
  data: T
  errors: string[]
  messages: string[]
}

type Response<T, R> = T extends null ? R : ApiResponse<T>;

export async function useApi<T, R = null>(
  request: string,
  options: any = {},
  errorResponse = false,
): Promise<Response<T, R>> {
    const token = useCookie('auth-token')

  const headers = {
    ...useRequestHeaders(['cookie']),
    ...options?.headers,
    ...(token.value ? { 'Authorization': `Bearer ${token.value}` } : {}),
  };
  const config = useRuntimeConfig();
  const nuxtApp = useNuxtApp();

  let result = {} as Promise<Response<T, R>>;

  try {
    result = await $fetch(request, {
      ...options,
      baseURL: config.public.apiBase as string,
      headers,
      }) as Promise<Response<T, R>>;
  } catch (e: any) {
    if (e.response.status === 403) {
      nuxtApp.runWithContext(() => navigateTo('/'));
    }

    if (!errorResponse) {
      throw new Error(`${request}. Failed to get data`);
    } else {
      throw e;
    }
  }

  return result || true;
}