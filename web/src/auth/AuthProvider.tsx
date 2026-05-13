import {
  createContext,
  useContext,
  useEffect,
  useRef,
  useState,
} from 'react';
import {
  api,
  normalizeApiError,
  registerAuthFailureHandler,
  setAuthToken,
} from '../lib/api';
import {
  clearStoredUser,
  clearStoredToken,
  getStoredToken,
  getStoredUser,
  storeUser,
} from './tokenStorage';

type UserRole = 'traveler' | 'travel_agency' | 'admin';

export interface AuthUser {
  id: number;
  name: string;
  first_name: string;
  last_name: string;
  email: string;
  role: UserRole;
  account_status: string;
  profile_completed: boolean;
}

interface AuthPayload {
  user: AuthUser;
  token: string;
  token_type: string;
  expires_in: number;
}

interface RegisterPayload {
  first_name: string;
  last_name: string;
  email: string;
  password: string;
  password_confirmation: string;
  role: 'traveler' | 'travel_agency';
  agency_name?: string;
}

interface AuthContextValue {
  user: AuthUser | null;
  isAuthenticated: boolean;
  isBootstrapping: boolean;
  error: string | null;
  login: (payload: { email: string; password: string }) => Promise<AuthUser>;
  register: (payload: RegisterPayload) => Promise<AuthUser>;
  logout: () => Promise<void>;
  syncUser: (user: AuthUser) => void;
  refreshUser: () => Promise<AuthUser | null>;
  clearError: () => void;
}

const AuthContext = createContext<AuthContextValue | null>(null);

function normalizeAuthUser(user: AuthUser): AuthUser {
  const firstName = user.first_name || user.name.split(' ')[0] || '';
  const lastName = user.last_name || user.name.split(' ').slice(1).join(' ');
  const name = user.name || [firstName, lastName].filter(Boolean).join(' ');

  return {
    ...user,
    name,
    first_name: firstName,
    last_name: lastName,
    profile_completed: Boolean(user.profile_completed),
  };
}

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const storedUser = getStoredUser<AuthUser>();
  const normalizedStoredUser = storedUser ? normalizeAuthUser(storedUser) : null;
  const [user, setUser] = useState<AuthUser | null>(normalizedStoredUser);
  const [isBootstrapping, setIsBootstrapping] = useState(() => {
    const token = getStoredToken();
    return Boolean(token && !normalizedStoredUser);
  });
  const [error, setError] = useState<string | null>(null);
  const bootstrapped = useRef(false);

  useEffect(() => {
    if (bootstrapped.current) {
      return;
    }

    bootstrapped.current = true;

    const bootstrap = async () => {
      const token = getStoredToken();

      if (!token) {
        setIsBootstrapping(false);
        return;
      }

      setAuthToken(token);

      if (normalizedStoredUser) {
        setUser(normalizedStoredUser);
        setIsBootstrapping(false);
      }

      try {
        const me = await api.get<{ user: AuthUser }>('/api/v1/auth/me');
        const nextUser = normalizeAuthUser(me.data.user);
        setUser(nextUser);
        storeUser(nextUser);
      } catch {
        clearStoredToken();
        clearStoredUser();
        setAuthToken(null);
        setUser(null);
      } finally {
        setIsBootstrapping(false);
      }
    };

    void bootstrap();
  }, []);

  useEffect(() => {
    registerAuthFailureHandler(() => {
      setUser(null);
      setError(null);
      clearStoredUser();
    });

    return () => registerAuthFailureHandler(null);
  }, []);

  const acceptAuth = (payload: AuthPayload) => {
    const nextUser = normalizeAuthUser(payload.user);
    setAuthToken(payload.token);
    setUser(nextUser);
    storeUser(nextUser);
    setError(null);

    return nextUser;
  };

  const login = async (payload: { email: string; password: string }) => {
    try {
      const response = await api.post<AuthPayload>('/api/v1/auth/login', payload);

      return acceptAuth(response.data);
    } catch (caughtError) {
      const message = normalizeApiError(caughtError);
      setError(message);
      throw new Error(message);
    }
  };

  const register = async (payload: RegisterPayload) => {
    try {
      const response = await api.post<AuthPayload>('/api/v1/auth/register', payload);

      return acceptAuth(response.data);
    } catch (caughtError) {
      const message = normalizeApiError(caughtError);
      setError(message);
      throw new Error(message);
    }
  };

  const refreshUser = async () => {
    try {
      const response = await api.get<{ user: AuthUser }>('/api/v1/auth/me');
      const nextUser = normalizeAuthUser(response.data.user);
      setUser(nextUser);
      storeUser(nextUser);
      return nextUser;
    } catch (caughtError) {
      const message = normalizeApiError(caughtError);
      setError(message);
      throw new Error(message);
    }
  };

  const logout = async () => {
    try {
      await api.post('/api/v1/auth/logout');
    } catch {
      // Clear local auth state even if the token is already invalid.
    } finally {
      clearStoredToken();
      clearStoredUser();
      setAuthToken(null);
      setUser(null);
      setError(null);
    }
  };

  return (
    <AuthContext.Provider
      value={{
        user,
        isAuthenticated: user !== null,
        isBootstrapping,
        error,
        login,
        register,
        logout,
        syncUser: (nextUser) => {
          const normalizedUser = normalizeAuthUser(nextUser);
          setUser(normalizedUser);
          storeUser(normalizedUser);
        },
        refreshUser,
        clearError: () => setError(null),
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);

  if (!context) {
    throw new Error('useAuth must be used inside AuthProvider.');
  }

  return context;
}
