import axios, { AxiosError, type InternalAxiosRequestConfig } from 'axios';
import { clearStoredToken, clearStoredUser, getStoredToken, storeToken } from '../auth/tokenStorage';

const baseURL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000';

type AuthFailureHandler = () => void;

interface RetryableRequestConfig extends InternalAxiosRequestConfig {
  _retry?: boolean;
}

let authFailureHandler: AuthFailureHandler | null = null;
let refreshPromise: Promise<string | null> | null = null;
let currentToken: string | null = getStoredToken();

const refreshClient = axios.create({
  baseURL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

export const api = axios.create({
  baseURL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use((config) => {
  if (currentToken) {
    config.headers.Authorization = `Bearer ${currentToken}`;
  }

  if (typeof FormData !== 'undefined' && config.data instanceof FormData) {
    delete config.headers['Content-Type'];
  }

  return config;
});

api.interceptors.response.use(
  (response) => response,
  async (error: AxiosError) => {
    const responseStatus = error.response?.status;
    const originalRequest = error.config as RetryableRequestConfig | undefined;

    if (!originalRequest || originalRequest._retry || responseStatus !== 401 || !currentToken) {
      if (responseStatus === 401) {
        clearLocalSession();
      }

      return Promise.reject(error);
    }

    originalRequest._retry = true;

    try {
      const refreshedToken = await refreshToken();

      if (!refreshedToken) {
        clearLocalSession();
        return Promise.reject(error);
      }

      originalRequest.headers.Authorization = `Bearer ${refreshedToken}`;
      return api(originalRequest);
    } catch (refreshError) {
      clearLocalSession();
      return Promise.reject(refreshError);
    }
  },
);

export function setAuthToken(token: string | null) {
  currentToken = token;

  if (token) {
    storeToken(token);
    api.defaults.headers.common.Authorization = `Bearer ${token}`;
    refreshClient.defaults.headers.common.Authorization = `Bearer ${token}`;
    return;
  }

  delete api.defaults.headers.common.Authorization;
  delete refreshClient.defaults.headers.common.Authorization;
}

export function registerAuthFailureHandler(handler: AuthFailureHandler | null) {
  authFailureHandler = handler;
}

export function normalizeApiError(error: unknown): string {
  if (typeof error === 'object' && error !== null && 'response' in error) {
    const response = (error as {
      response?: { data?: { message?: string; errors?: Record<string, string[]> } };
    }).response;

    const validationErrors = response?.data?.errors;

    if (validationErrors) {
      const first = Object.values(validationErrors)[0]?.[0];

      if (first) {
        return first;
      }
    }

    if (response?.data?.message) {
      return response.data.message;
    }
  }

  if (error instanceof Error && error.message) {
    return error.message;
  }

  return 'Something went wrong while contacting the API.';
}

async function refreshToken(): Promise<string | null> {
  if (!currentToken) {
    return null;
  }

  if (!refreshPromise) {
    refreshPromise = refreshClient
      .post<{ token: string }>('/api/v1/auth/refresh')
      .then((response) => {
        const token = response.data.token;
        setAuthToken(token);
        return token;
      })
      .catch(() => {
        clearLocalSession();
        return null;
      })
      .finally(() => {
        refreshPromise = null;
      });
  }

  return refreshPromise;
}

function clearLocalSession() {
  clearStoredToken();
  clearStoredUser();
  setAuthToken(null);
  authFailureHandler?.();
}
