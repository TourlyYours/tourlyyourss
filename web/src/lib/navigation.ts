import type { AuthUser } from '../auth/AuthProvider';

export function getDefaultPath(user: Pick<AuthUser, 'role' | 'profile_completed'>): string {
  if (user.role === 'admin') {
    return '/admin/dashboard';
  }

  if (user.role === 'travel_agency') {
    return '/agency/dashboard';
  }

  return user.profile_completed ? '/traveler/dashboard' : '/traveler/questionnaire';
}
