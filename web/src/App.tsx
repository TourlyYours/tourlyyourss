import { lazy, Suspense } from 'react';
import { Navigate, Route, Routes, useLocation } from 'react-router-dom';
import { ProtectedRoute } from './components/ProtectedRoute';
import { RouteErrorBoundary } from './components/RouteErrorBoundary';
import { DashboardShell } from './components/DashboardShell';
import { useAuth } from './auth/AuthProvider';
import { getDefaultPath } from './lib/navigation';
import { AuthPage } from './pages/AuthPage';
import { TravelerQuestionnairePage } from './pages/TravelerQuestionnairePage';

const AdminAgencyVerificationPage = lazy(async () => {
  const module = await import('./pages/AdminAgencyVerificationPage');
  return { default: module.AdminAgencyVerificationPage };
});
const AdminModerationPage = lazy(async () => {
  const module = await import('./pages/AdminModerationPage');
  return { default: module.AdminModerationPage };
});
const AdminModerateContentPage = lazy(async () => {
  const module = await import('./pages/AdminModerateContentPage');
  return { default: module.AdminModerateContentPage };
});
const AdminReportsLogsPage = lazy(async () => {
  const module = await import('./pages/AdminReportsLogsPage');
  return { default: module.AdminReportsLogsPage };
});
const AdminUserManagementPage = lazy(async () => {
  const module = await import('./pages/AdminUserManagementPage');
  return { default: module.AdminUserManagementPage };
});
const AdminDashboardPage = lazy(async () => {
  const module = await import('./pages/AdminDashboardPage');
  return { default: module.AdminDashboardPage };
});
const AgencyPackagesPage = lazy(async () => {
  const module = await import('./pages/AgencyPackagesPage');
  return { default: module.AgencyPackagesPage };
});
const AgencyPackageFormPage = lazy(async () => {
  const module = await import('./pages/AgencyPackageFormPage');
  return { default: module.AgencyPackageFormPage };
});
const AgencyProfilePage = lazy(async () => {
  const module = await import('./pages/AgencyProfilePage');
  return { default: module.AgencyProfilePage };
});
const AgencyVerificationPage = lazy(async () => {
  const module = await import('./pages/AgencyVerificationPage');
  return { default: module.AgencyVerificationPage };
});
const AgencyDashboardPage = lazy(async () => {
  const module = await import('./pages/AgencyDashboardPage');
  return { default: module.AgencyDashboardPage };
});
const TravelerAgenciesPage = lazy(async () => {
  const module = await import('./pages/TravelerAgenciesPage');
  return { default: module.TravelerAgenciesPage };
});
const TravelerAgencyDetailPage = lazy(async () => {
  const module = await import('./pages/TravelerAgencyDetailPage');
  return { default: module.TravelerAgencyDetailPage };
});
const TravelerCommunityItinerariesPage = lazy(async () => {
  const module = await import('./pages/TravelerCommunityItinerariesPage');
  return { default: module.TravelerCommunityItinerariesPage };
});
const TravelerCommunityItineraryDetailPage = lazy(async () => {
  const module = await import('./pages/TravelerCommunityItineraryDetailPage');
  return { default: module.TravelerCommunityItineraryDetailPage };
});
const TravelerDestinationsPage = lazy(async () => {
  const module = await import('./pages/TravelerDestinationsPage');
  return { default: module.TravelerDestinationsPage };
});
const TravelerDestinationDetailPage = lazy(async () => {
  const module = await import('./pages/TravelerDestinationDetailPage');
  return { default: module.TravelerDestinationDetailPage };
});
const TravelerDashboardPage = lazy(async () => {
  const module = await import('./pages/TravelerDashboardPage');
  return { default: module.TravelerDashboardPage };
});
const TravelerItinerariesPage = lazy(async () => {
  const module = await import('./pages/TravelerItinerariesPage');
  return { default: module.TravelerItinerariesPage };
});
const TravelerItineraryCreatePage = lazy(async () => {
  const module = await import('./pages/TravelerItineraryCreatePage');
  return { default: module.TravelerItineraryCreatePage };
});
const TravelerItineraryDetailPage = lazy(async () => {
  const module = await import('./pages/TravelerItineraryDetailPage');
  return { default: module.TravelerItineraryDetailPage };
});
const TravelerItineraryEditPage = lazy(async () => {
  const module = await import('./pages/TravelerItineraryEditPage');
  return { default: module.TravelerItineraryEditPage };
});
const TravelerReviewsPage = lazy(async () => {
  const module = await import('./pages/TravelerReviewsPage');
  return { default: module.TravelerReviewsPage };
});
const TravelerSubmissionStatusPage = lazy(async () => {
  const module = await import('./pages/TravelerSubmissionStatusPage');
  return { default: module.TravelerSubmissionStatusPage };
});
const UserProfilePage = lazy(async () => {
  const module = await import('./pages/UserProfilePage');
  return { default: module.UserProfilePage };
});

function HomeRedirect() {
  const { isAuthenticated, user, isBootstrapping } = useAuth();

  if (isBootstrapping) {
    return <div className="app-loading">Restoring session…</div>;
  }

  if (!isAuthenticated || !user) {
    return <Navigate to="/login" replace />;
  }

  return <Navigate to={getDefaultPath(user)} replace />;
}

function RouteTransitionFallback() {
  const { user, isAuthenticated, isBootstrapping } = useAuth();
  const location = useLocation();

  if (isBootstrapping || !isAuthenticated || !user) {
    return <div className="app-loading">Loading page…</div>;
  }

  const fallbackTitle = getFallbackTitle(location.pathname, user.role);
  const fallbackEyebrow = getFallbackEyebrow(user.role);

  return (
    <DashboardShell eyebrow={fallbackEyebrow} title={fallbackTitle}>
      <div className="route-loading-panel" aria-live="polite">
        <div className="route-loading-grid">
          <div className="ty-skeleton route-loading-card route-loading-card-tall" />
          <div className="ty-skeleton route-loading-card" />
          <div className="ty-skeleton route-loading-card" />
        </div>
      </div>
    </DashboardShell>
  );
}

function getFallbackEyebrow(role: 'traveler' | 'travel_agency' | 'admin') {
  if (role === 'admin') {
    return 'Admin Panel';
  }

  if (role === 'travel_agency') {
    return 'Agency Workspace';
  }

  return 'Traveler Planner';
}

function getFallbackTitle(pathname: string, role: 'traveler' | 'travel_agency' | 'admin') {
  if (role === 'admin') {
    if (pathname.startsWith('/admin/reports-logs')) return 'Reports & Logs';
    if (pathname.startsWith('/admin/user-management')) return 'User Management';
    if (pathname.startsWith('/admin/agency-verification')) return 'Agency Verification';
    if (pathname.startsWith('/admin/moderation')) return 'Moderation';
    if (pathname.startsWith('/admin/moderate-content')) return 'Moderate Content';
    return 'Dashboard Overview';
  }

  if (role === 'travel_agency') {
    if (pathname.startsWith('/agency/packages')) return 'Tour Packages';
    if (pathname.startsWith('/agency/profile')) return 'Profile';
    if (pathname.startsWith('/agency/verification')) return 'Agency Verification';
    return 'Dashboard';
  }

  if (pathname.startsWith('/traveler/itineraries')) return 'My Itineraries';
  if (pathname.startsWith('/traveler/destinations')) return 'Destinations';
  if (pathname.startsWith('/traveler/community-itineraries')) return 'Community Itineraries';
  if (pathname.startsWith('/traveler/agencies')) return 'Travel Agencies';
  if (pathname.startsWith('/traveler/reviews')) return 'My Reviews';
  if (pathname.startsWith('/traveler/submission-status')) return 'Submission Status';
  if (pathname.startsWith('/traveler/questionnaire')) return 'Questionnaire';
  if (pathname.startsWith('/profile')) return 'Profile';

  return 'Dashboard';
}

export default function App() {
  const location = useLocation();

  return (
    <Suspense fallback={<RouteTransitionFallback />}>
      <Routes key={location.pathname} location={location}>
        <Route path="/" element={<HomeRedirect />} />
        <Route path="/login" element={<AuthPage mode="login" />} />
        <Route path="/register" element={<AuthPage mode="register" />} />
        <Route
          path="/admin/dashboard"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminDashboardPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/moderation"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminModerationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/moderation/:section"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminModerationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/moderation/:section/:itemId"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminModerationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/moderate-content"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminModerateContentPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/agency-verification"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminAgencyVerificationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/agency-verification/:agencyId"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminAgencyVerificationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/user-management"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminUserManagementPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/admin/reports-logs"
          element={
            <ProtectedRoute roles={['admin']}>
              <AdminReportsLogsPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/dashboard"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyDashboardPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/verification"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyVerificationPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/profile"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyProfilePage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/packages"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyPackagesPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/packages/create"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyPackageFormPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/agency/packages/:packageId/edit"
          element={
            <ProtectedRoute roles={['travel_agency']}>
              <AgencyPackageFormPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/dashboard"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerDashboardPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/destinations"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerDestinationsPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/destinations/:destinationId"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerDestinationDetailPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/community-itineraries"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerCommunityItinerariesPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/community-itineraries/:itineraryId"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerCommunityItineraryDetailPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/agencies"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerAgenciesPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/agencies/:agencyId"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerAgencyDetailPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/questionnaire"
          element={
            <RouteErrorBoundary routeLabel="Traveler questionnaire">
              <ProtectedRoute roles={['traveler']}>
                <TravelerQuestionnairePage />
              </ProtectedRoute>
            </RouteErrorBoundary>
          }
        />
        <Route
          path="/traveler/reviews"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerReviewsPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/submission-status"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerSubmissionStatusPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/itineraries"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerItinerariesPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/itineraries/create"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerItineraryCreatePage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/itineraries/:itineraryId"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerItineraryDetailPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/traveler/itineraries/:itineraryId/edit"
          element={
            <ProtectedRoute roles={['traveler']}>
              <TravelerItineraryEditPage />
            </ProtectedRoute>
          }
        />
        <Route
          path="/profile"
          element={
            <ProtectedRoute>
              <UserProfilePage />
            </ProtectedRoute>
          }
        />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </Suspense>
  );
}
