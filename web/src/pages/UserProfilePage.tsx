import { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { type AuthUser, useAuth } from '../auth/AuthProvider';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface TravelerProfileSummary {
  personality_type?: string | null;
  travel_pace?: string | null;
  budget_preference?: string | null;
  trip_intensity?: string | null;
  activity_preferences?: string[];
  travel_styles?: string[];
  questionnaire_answers?: {
    travel_style?: string;
    interests?: string[];
  };
}

interface ProfileResponse {
  user: AuthUser & {
    created_at?: string | null;
  };
  member_since?: string | null;
  traveler_profile?: TravelerProfileSummary | null;
}

interface TravelerDashboardStats {
  stats: Record<string, number>;
}

const interestLabels: Record<string, string> = {
  beaches_islands: 'Beaches & Islands',
  mountain_hiking: 'Mountains & Hiking',
  culture_heritage: 'Culture & Heritage',
  food_dining: 'Food & Dining',
  relaxation_spa: 'Relaxation & Spa',
  eco_nature: 'Eco & Nature',
};

const styleLabels: Record<string, string> = {
  luxury_comfort: 'Luxury & Comfort',
  budget_friendly: 'Budget-Friendly',
  balanced_mix: 'Balanced Mix',
  adventurous: 'Adventurous',
};

function formatDate(value?: string | null) {
  if (!value) {
    return 'Unavailable';
  }

  const parsed = new Date(value);
  if (Number.isNaN(parsed.getTime())) {
    return 'Unavailable';
  }

  return parsed.toLocaleDateString(undefined, {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
  });
}

function labelize(value?: string | null) {
  if (!value) {
    return 'Not set';
  }

  return value
    .split('_')
    .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
    .join(' ');
}

function roleLabel(role: AuthUser['role']) {
  if (role === 'admin') {
    return 'Administrator';
  }

  if (role === 'travel_agency') {
    return 'Travel Agency';
  }

  return 'Traveler';
}

function heroCopy(role: AuthUser['role']) {
  if (role === 'admin') {
    return {
      kicker: 'Platform Access',
      title: 'My Profile',
      description: 'Manage your account details and keep your platform access information current for moderation, reporting, and review workflows.',
    };
  }

  if (role === 'travel_agency') {
    return {
      kicker: 'Account Settings',
      title: 'My Profile',
      description: 'Manage your login identity and jump to your agency profile when you need to update the public business details travelers see.',
    };
  }

  return {
    kicker: 'Traveler Profile',
    title: 'My Profile',
    description: 'Keep your account details current so itinerary generation, destination discovery, and agency matching stay aligned with your travel preferences.',
  };
}

export function UserProfilePage() {
  const navigate = useNavigate();
  const { user, syncUser, logout } = useAuth();
  const [form, setForm] = useState({ first_name: '', last_name: '', email: '' });
  const [deletePassword, setDeletePassword] = useState('');
  const [stats, setStats] = useState({ trips: 0, reviews: 0, submissions: 0, saved_plans: 0 });
  const [saveStatus, setSaveStatus] = useState<string | null>(null);
  const [saveError, setSaveError] = useState<string | null>(null);
  const [deleteError, setDeleteError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isSaving, setIsSaving] = useState(false);
  const [isDeleting, setIsDeleting] = useState(false);
  const [profileUser, setProfileUser] = useState<ProfileResponse['user'] | null>(null);
  const [travelerProfile, setTravelerProfile] = useState<TravelerProfileSummary | null>(null);

  useEffect(() => {
    const bootstrap = async () => {
      try {
        const profileResponse = await api.get<ProfileResponse>('/api/v1/profile');
        setProfileUser(profileResponse.data.user);
        setTravelerProfile(profileResponse.data.traveler_profile ?? null);
        setForm({
          first_name: profileResponse.data.user.first_name,
          last_name: profileResponse.data.user.last_name,
          email: profileResponse.data.user.email,
        });

        if (profileResponse.data.user.role === 'traveler') {
          const dashboardResponse = await api.get<TravelerDashboardStats>('/api/v1/traveler/dashboard');
          setStats({
            trips: dashboardResponse.data.stats.total_itineraries ?? 0,
            reviews: dashboardResponse.data.stats.total_reviews ?? 0,
            submissions: dashboardResponse.data.stats.pending_submissions ?? 0,
            saved_plans: dashboardResponse.data.stats.saved_plans ?? 0,
          });
        }
      } catch (caughtError) {
        setSaveError(normalizeApiError(caughtError));
      } finally {
        setIsLoading(false);
      }
    };

    void bootstrap();
  }, []);

  const handleSave = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setSaveStatus(null);
    setSaveError(null);

    try {
      const response = await api.patch<ProfileResponse & { message: string }>('/api/v1/profile', form);
      syncUser(response.data.user);
      setProfileUser(response.data.user);
      setSaveStatus(response.data.message);
    } catch (caughtError) {
      setSaveError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  const handleDelete = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsDeleting(true);
    setDeleteError(null);

    try {
      await api.delete('/api/v1/profile', { data: { password: deletePassword } });
      await logout();
      navigate('/login', { replace: true });
    } catch (caughtError) {
      setDeleteError(normalizeApiError(caughtError));
    } finally {
      setIsDeleting(false);
    }
  };

  const activeUser = profileUser ?? user;
  const displayName = [form.first_name, form.last_name].filter(Boolean).join(' ') || activeUser?.name || 'User';
  const initial = displayName.slice(0, 1).toUpperCase();
  const memberSince = formatDate(profileUser?.created_at ?? null);
  const copy = heroCopy(activeUser?.role ?? 'traveler');
  const questionnaire = activeUser?.role === 'traveler'
    ? {
        style: styleLabels[travelerProfile?.questionnaire_answers?.travel_style || ''] || 'Not set',
        interests: (travelerProfile?.questionnaire_answers?.interests || [])
          .map((interest) => interestLabels[interest] || interest),
      }
    : null;
  const statMeta: Array<{ key: keyof typeof stats; label: string }> = [
    { key: 'trips', label: 'Itineraries' },
    { key: 'reviews', label: 'Reviews' },
    { key: 'submissions', label: 'Submissions' },
    { key: 'saved_plans', label: 'Saved Plans' },
  ];
  const travelerSummaryRows = [
    { label: 'Travel style', value: questionnaire?.style || 'Not set' },
    { label: 'Travel pace', value: labelize(travelerProfile?.travel_pace) },
    { label: 'Budget preference', value: labelize(travelerProfile?.budget_preference) },
    { label: 'Trip intensity', value: labelize(travelerProfile?.trip_intensity) },
  ];

  return (
    <DashboardShell eyebrow="Account Settings" title="My Profile">
      {isLoading ? (
        <div className="dashboard-stack">
          <div className="ty-skeleton" style={{ height: '136px', borderRadius: '1.6rem' }} />
          <div className="profile-shell">
            <div className="dashboard-stack">
              <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1.2rem' }} />
              <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1.2rem' }} />
            </div>
            <div className="dashboard-stack">
              <div className="ty-skeleton" style={{ height: '250px', borderRadius: '1.2rem' }} />
              <div className="ty-skeleton" style={{ height: '250px', borderRadius: '1.2rem' }} />
            </div>
          </div>
        </div>
      ) : (
        <div className="dashboard-stack">
          <section className="traveler-itineraries-hero profile-hero">
            <div>
              <p className="traveler-itineraries-kicker">{copy.kicker}</p>
              <h1>{copy.title}</h1>
              <p>{copy.description}</p>
            </div>

            <div className="profile-hero-actions">
              {activeUser?.role === 'traveler' ? (
                <Link className="ty-btn-secondary" to="/traveler/questionnaire?mode=retake">
                  Retake Questionnaire
                </Link>
              ) : null}
              {activeUser?.role === 'travel_agency' ? (
                <Link className="ty-btn-secondary" to="/agency/profile">
                  Open Agency Profile
                </Link>
              ) : null}
              <button className="traveler-itineraries-hero-cta" disabled={isSaving} form="profile-edit-form" type="submit">
                {isSaving ? 'Saving…' : 'Save Changes'}
              </button>
            </div>
          </section>

          <section className="profile-shell">
            <aside className="profile-sidebar">
              <article className="profile-surface profile-overview-card profile-overview-card-centered">
                <div className="profile-overview-top">
                  <span className="profile-avatar">{initial}</span>
                  <div className="profile-overview-copy">
                    <h2>{displayName}</h2>
                    <p>{form.email}</p>
                  </div>
                </div>

                <dl className="profile-meta-list">
                  <div className="profile-meta-item">
                    <dt>Member since</dt>
                    <dd>{memberSince}</dd>
                  </div>
                  <div className="profile-meta-item">
                    <dt>Role access</dt>
                    <dd>{roleLabel(activeUser?.role ?? 'traveler')}</dd>
                  </div>
                  <div className="profile-meta-item">
                    <dt>Account status</dt>
                    <dd>{labelize(activeUser?.account_status)}</dd>
                  </div>
                  <div className="profile-meta-item">
                    <dt>Profile completion</dt>
                    <dd>{activeUser?.profile_completed ? 'Completed' : 'Incomplete'}</dd>
                  </div>
                </dl>
              </article>

              {activeUser?.role === 'traveler' ? (
                <>
                  <article className="profile-surface profile-activity-card">
                    <div className="profile-card-head">
                      <div>
                        <h3 className="profile-card-title">Traveler Activity</h3>
                      </div>
                    </div>

                    <div className="profile-stats-grid">
                      {statMeta.map((item) => (
                        <div className="profile-stat-tile" key={item.key}>
                          <strong>{stats[item.key]}</strong>
                          <span>{item.label}</span>
                        </div>
                      ))}
                    </div>
                  </article>

                </>
              ) : null}

              {activeUser?.role !== 'traveler' ? (
                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Activity Snapshot</p>
                      <h3 className="profile-card-title">Traveler Activity</h3>
                    </div>
                  </div>

                  <div className="profile-stats-grid">
                    {statMeta.map((item) => (
                      <div className="profile-stat-tile" key={item.key}>
                        <strong>{stats[item.key]}</strong>
                        <span>{item.label}</span>
                      </div>
                    ))}
                  </div>
                </article>
              ) : null}
            </aside>

            <div className="profile-content">
              <article className="profile-surface profile-personal-card">
                <div className="profile-card-head">
                  <div>
                    <h3 className="profile-card-title">Personal Information</h3>
                  </div>
                </div>

                <form className="resource-form profile-form-grid" id="profile-edit-form" onSubmit={handleSave}>
                  <label>
                    <span>First Name</span>
                    <input
                      className="ty-input"
                      onChange={(event) => setForm((current) => ({ ...current, first_name: event.target.value }))}
                      required
                      type="text"
                      value={form.first_name}
                    />
                  </label>
                  <label>
                    <span>Last Name</span>
                    <input
                      className="ty-input"
                      onChange={(event) => setForm((current) => ({ ...current, last_name: event.target.value }))}
                      required
                      type="text"
                      value={form.last_name}
                    />
                  </label>
                  <label>
                    <span>Email Address</span>
                    <input
                      className="ty-input"
                      onChange={(event) => setForm((current) => ({ ...current, email: event.target.value }))}
                      required
                      type="email"
                      value={form.email}
                    />
                  </label>
                  {saveStatus ? <p className="form-success">{saveStatus}</p> : null}
                  {saveError ? <p className="form-error">{saveError}</p> : null}
                </form>
              </article>

              {activeUser?.role === 'traveler' ? (
                <article className="profile-surface profile-preferences-card">
                  <div className="profile-card-head">
                    <div>
                      <h3 className="profile-card-title">Travel Preferences</h3>
                    </div>
                    <Link className="card-link" to="/traveler/questionnaire?mode=retake">
                      Retake questionnaire →
                    </Link>
                  </div>

                  <div className="profile-preference-stack">
                    <div className="profile-summary-grid profile-summary-grid-compact">
                      {travelerSummaryRows.map((item) => (
                        <div className="profile-summary-tile" key={item.label}>
                          <span>{item.label}</span>
                          <strong>{item.value}</strong>
                        </div>
                      ))}
                    </div>
                  </div>
                </article>
              ) : (
                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Account Context</p>
                      <h3 className="profile-card-title">Access Summary</h3>
                    </div>
                  </div>

                  <p className="profile-card-copy">
                    This page controls your account identity only. Operational tools, moderation queues, and role-specific workflows remain in their dedicated sections of the system.
                  </p>

                  <div className="profile-summary-grid">
                    <div className="profile-summary-tile">
                      <span>Primary role</span>
                      <strong>{roleLabel(activeUser?.role ?? 'traveler')}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Status</span>
                      <strong>{labelize(activeUser?.account_status)}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Profile completion</span>
                      <strong>{activeUser?.profile_completed ? 'Completed' : 'Incomplete'}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Member since</span>
                      <strong>{memberSince}</strong>
                    </div>
                  </div>
                </article>
              )}

              <article className="profile-surface profile-danger-zone" id="profile-danger-zone">
                <div className="profile-card-head">
                  <div>
                    <h3 className="profile-card-title">Delete Account</h3>
                  </div>
                </div>

                <p className="profile-card-copy">
                  This removes your account and ends the active session immediately. This action cannot be undone.
                </p>

                <form className="resource-form profile-form-grid" id="delete-account-form" onSubmit={handleDelete}>
                  <label>
                    <span>Confirm password</span>
                    <input
                      className="ty-input"
                      onChange={(event) => setDeletePassword(event.target.value)}
                      required
                      type="password"
                      value={deletePassword}
                    />
                  </label>
                  {deleteError ? <p className="form-error">{deleteError}</p> : null}
                  <div className="profile-danger-actions">
                    <button className="danger-button" disabled={isDeleting} type="submit">
                      {isDeleting ? 'Deleting…' : 'Delete Account'}
                    </button>
                  </div>
                </form>
              </article>
            </div>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
