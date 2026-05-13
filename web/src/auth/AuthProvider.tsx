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
  name: string;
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

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const storedUser = getStoredUser<AuthUser>();
  const [user, setUser] = useState<AuthUser | null>(storedUser);
  const [isBootstrapping, setIsBootstrapping] = useState(() => {
    const token = getStoredToken();
    return Boolean(token && !storedUser);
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

       if (storedUser) {
        setUser(storedUser);
        setIsBootstrapping(false);
      }

      try {
        const me = await api.get<{ user: AuthUser }>('/api/v1/auth/me');
        setUser(me.data.user);
        storeUser(me.data.user);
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
    setAuthToken(payload.token);
    setUser(payload.user);
    storeUser(payload.user);
    setError(null);

    return payload.user;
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
      setUser(response.data.user);
      storeUser(response.data.user);
      return response.data.user;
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
          setUser(nextUser);
          storeUser(nextUser);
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
