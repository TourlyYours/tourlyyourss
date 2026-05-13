import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from '../auth/AuthProvider';
import { getDefaultPath } from '../lib/navigation';

export function ProtectedRoute({
  children,
  roles,
}: {
  children: React.ReactNode;
  roles?: Array<'traveler' | 'travel_agency' | 'admin'>;
}) {
  const { user, isAuthenticated, isBootstrapping } = useAuth();
  const location = useLocation();

  if (isBootstrapping) {
    return <div className="app-loading">Checking credentials…</div>;
  }

  if (!isAuthenticated || !user) {
    return <Navigate to="/login" replace />;
  }

  if (roles && !roles.includes(user.role)) {
    return <Navigate to="/" replace />;
  }

  if (
    user.role === 'traveler' &&
    !user.profile_completed &&
    location.pathname !== '/traveler/questionnaire'
  ) {
    return <Navigate to="/traveler/questionnaire" replace />;
  }

  if (
    user.role === 'traveler' &&
    user.profile_completed &&
    location.pathname === '/traveler/questionnaire'
  ) {
    return <Navigate to={getDefaultPath(user)} replace />;
  }

  return <>{children}</>;
}
