import { useEffect, useState } from 'react';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';
import { useAuth, type AuthUser } from '../auth/AuthProvider';

interface AgencyProfileResponse {
  user: AuthUser & {
    created_at?: string | null;
  };
  member_since?: string | null;
  agency: {
    agency_name: string;
    description: string | null;
    province: string | null;
    phone: string | null;
    contact_link: string | null;
    facebook_url: string | null;
    instagram_url: string | null;
    website: string | null;
    verification_status: string;
  } | null;
}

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

export function AgencyProfilePage() {
  const { user, logout } = useAuth();
  const [account, setAccount] = useState<AgencyProfileResponse['user'] | null>(null);
  const [form, setForm] = useState({
    agency_name: '',
    description: '',
    province: '',
    phone: '',
    contact_link: '',
    facebook_url: '',
    instagram_url: '',
    website: '',
  });
  const [verificationStatus, setVerificationStatus] = useState('draft');
  const [saveStatus, setSaveStatus] = useState<string | null>(null);
  const [saveError, setSaveError] = useState<string | null>(null);
  const [deleteError, setDeleteError] = useState<string | null>(null);
  const [deletePassword, setDeletePassword] = useState('');
  const [isLoading, setIsLoading] = useState(true);
  const [isSaving, setIsSaving] = useState(false);
  const [isDeleting, setIsDeleting] = useState(false);
  const [isEditing, setIsEditing] = useState(false);

  useEffect(() => {
    void api
      .get<AgencyProfileResponse>('/api/v1/agency/profile')
      .then((response) => {
        setAccount(response.data.user);

        if (!response.data.agency) {
          return;
        }

        setForm({
          agency_name: response.data.agency.agency_name || '',
          description: response.data.agency.description || '',
          province: response.data.agency.province || '',
          phone: response.data.agency.phone || '',
          contact_link: response.data.agency.contact_link || '',
          facebook_url: response.data.agency.facebook_url || '',
          instagram_url: response.data.agency.instagram_url || '',
          website: response.data.agency.website || '',
        });
        setVerificationStatus(response.data.agency.verification_status);
      })
      .catch((caughtError) => setSaveError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  }, []);

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setSaveStatus(null);
    setSaveError(null);

    try {
      const response = await api.patch<AgencyProfileResponse & { message: string }>('/api/v1/agency/profile', form);
      setSaveStatus(response.data.message);
      setAccount(response.data.user);
      setVerificationStatus(response.data.agency?.verification_status || verificationStatus);
      setIsEditing(false);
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
      window.location.assign('/login');
    } catch (caughtError) {
      setDeleteError(normalizeApiError(caughtError));
    } finally {
      setIsDeleting(false);
    }
  };

  const initials = form.agency_name
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() || '')
    .join('') || 'A';
  const memberSince = formatDate(account?.created_at ?? null);
  const contactItems = [
    { label: 'Primary contact', value: form.contact_link, href: form.contact_link || undefined, meta: 'Open' },
    { label: 'Website', value: form.website, href: form.website || undefined, meta: 'Open' },
    { label: 'Facebook', value: form.facebook_url, href: form.facebook_url || undefined, meta: 'Open' },
    { label: 'Instagram', value: form.instagram_url, href: form.instagram_url || undefined, meta: 'Open' },
    { label: 'Phone', value: form.phone, href: form.phone ? `tel:${form.phone}` : undefined, meta: 'Call' },
    { label: 'Email', value: account?.email || user?.email || '', href: account?.email || user?.email ? `mailto:${account?.email || user?.email}` : undefined, meta: 'Email' },
  ].filter((item) => item.value);
  const verificationCopy = verificationStatus === 'approved'
    ? 'Your agency is verified and visible to travelers browsing recommended partners and destination-matched packages.'
    : 'Keep your business details accurate while verification is in progress so your public profile is ready once review is complete.';

  return (
    <DashboardShell eyebrow="Agency Setup" title="Agency Profile">
      <div className="dashboard-stack">
        {isLoading ? (
          <>
            <div className="ty-skeleton" style={{ height: '136px', borderRadius: '1.6rem' }} />
            <div className="profile-shell">
              <div className="dashboard-stack">
                <div className="ty-skeleton" style={{ height: '240px', borderRadius: '1.2rem' }} />
                <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1.2rem' }} />
              </div>
              <div className="dashboard-stack">
                <div className="ty-skeleton" style={{ height: '260px', borderRadius: '1.2rem' }} />
              </div>
            </div>
          </>
        ) : (
          <>
            <section className="traveler-itineraries-hero profile-hero">
              <div>
                <p className="traveler-itineraries-kicker">Agency Identity</p>
                <h1>Agency Profile</h1>
                <p>{verificationCopy}</p>
              </div>

              <div className="profile-hero-actions">
                {!isEditing ? (
                  <button className="ty-btn-secondary" onClick={() => setIsEditing(true)} type="button">
                    Edit Profile
                  </button>
                ) : null}
                <button className="traveler-itineraries-hero-cta" disabled={isSaving} form="agency-profile-form" type="submit">
                  {isSaving ? 'Saving…' : 'Save Changes'}
                </button>
              </div>
            </section>

            <section className="profile-shell">
              <aside className="profile-sidebar">
                <article className="profile-surface profile-overview-card">
                  <div className="profile-overview-top">
                    <span className="agency-profile-mark profile-avatar profile-avatar-square">{initials}</span>
                    <div className="profile-overview-copy">
                      <h2>{form.agency_name || 'Agency Profile'}</h2>
                      <p>{account?.email || user?.email}</p>
                    </div>
                  </div>

                  <div className="profile-chip-row">
                    <span className="profile-role-chip">Travel Agency</span>
                    <span className={`profile-status-chip${verificationStatus === 'approved' ? ' is-approved' : ''}`}>
                      {labelize(verificationStatus)}
                    </span>
                  </div>

                  <dl className="profile-meta-list">
                    <div className="profile-meta-item">
                      <dt>Member since</dt>
                      <dd>{memberSince}</dd>
                    </div>
                    <div className="profile-meta-item">
                      <dt>Province</dt>
                      <dd>{form.province || 'Not set'}</dd>
                    </div>
                    <div className="profile-meta-item">
                      <dt>Account status</dt>
                      <dd>{labelize(account?.account_status)}</dd>
                    </div>
                    <div className="profile-meta-item">
                      <dt>Profile completion</dt>
                      <dd>{account?.profile_completed ? 'Completed' : 'Incomplete'}</dd>
                    </div>
                  </dl>
                </article>

                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Verification</p>
                      <h3 className="profile-card-title">Agency Status</h3>
                    </div>
                  </div>
                  <div className="profile-context-banner">
                    {verificationStatus === 'approved'
                      ? 'Verified agencies can be displayed to travelers in agency discovery and itinerary recommendation flows.'
                      : 'Verification is still pending. Keep your profile and contact links accurate while administrators review the submission.'}
                  </div>
                </article>
              </aside>

              <div className="profile-content">
                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Public Overview</p>
                      <h3 className="profile-card-title">Agency Summary</h3>
                    </div>
                  </div>

                  <p className="profile-card-copy">
                    {form.description || 'Add a concise overview that explains your agency focus, specialties, and why travelers should trust your services.'}
                  </p>

                  <div className="profile-summary-grid">
                    <div className="profile-summary-tile">
                      <span>Agency name</span>
                      <strong>{form.agency_name || 'Not set'}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Verification</span>
                      <strong>{labelize(verificationStatus)}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Province</span>
                      <strong>{form.province || 'Not set'}</strong>
                    </div>
                    <div className="profile-summary-tile">
                      <span>Phone</span>
                      <strong>{form.phone || 'Not set'}</strong>
                    </div>
                  </div>
                </article>

                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Traveler Contact</p>
                      <h3 className="profile-card-title">Contact Channels</h3>
                    </div>
                  </div>

                  <div className="profile-link-list">
                    {contactItems.length > 0 ? (
                      contactItems.map((item) => (
                        <a className="profile-link-row" href={item.href} key={`${item.label}-${item.value}`} rel="noreferrer" target={item.meta === 'Open' ? '_blank' : undefined}>
                          <div>
                            <span>{item.label}</span>
                            <strong>{item.value}</strong>
                          </div>
                          <small>{item.meta}</small>
                        </a>
                      ))
                    ) : (
                      <div className="profile-context-banner">
                        No contact channels have been added yet. Add at least one so travelers can reach your agency after matching.
                      </div>
                    )}
                  </div>
                </article>

                <article className="profile-surface">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Editable Details</p>
                      <h3 className="profile-card-title">Agency Information</h3>
                    </div>
                  </div>

                  <form className="resource-form profile-form-grid" id="agency-profile-form" onSubmit={handleSubmit}>
                    <label>
                      <span>Agency Name</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, agency_name: event.target.value }))} required value={form.agency_name} />
                    </label>
                    <label>
                      <span>Province</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, province: event.target.value }))} value={form.province} />
                    </label>
                    <label className="profile-form-grid-wide">
                      <span>Description</span>
                      <textarea className="ty-input" onChange={(event) => setForm((current) => ({ ...current, description: event.target.value }))} rows={4} value={form.description} />
                    </label>
                    <label>
                      <span>Phone</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, phone: event.target.value }))} value={form.phone} />
                    </label>
                    <label>
                      <span>Primary Contact URL</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, contact_link: event.target.value }))} value={form.contact_link} />
                    </label>
                    <label>
                      <span>Facebook URL</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, facebook_url: event.target.value }))} value={form.facebook_url} />
                    </label>
                    <label>
                      <span>Instagram URL</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, instagram_url: event.target.value }))} value={form.instagram_url} />
                    </label>
                    <label className="profile-form-grid-wide">
                      <span>Website</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, website: event.target.value }))} value={form.website} />
                    </label>
                    {saveStatus ? <p className="form-success">{saveStatus}</p> : null}
                    {saveError ? <p className="form-error">{saveError}</p> : null}
                  </form>
                </article>

                <article className="profile-surface profile-danger-zone">
                  <div className="profile-card-head">
                    <div>
                      <p className="profile-section-eyebrow">Danger Zone</p>
                      <h3 className="profile-card-title">Delete Account</h3>
                    </div>
                  </div>

                  <p className="profile-card-copy">
                    Deleting this account removes your agency access and ends the active session. This action cannot be undone.
                  </p>

                  <form className="resource-form profile-form-grid" onSubmit={handleDelete}>
                    <label>
                      <span>Confirm password</span>
                      <input className="ty-input" onChange={(event) => setDeletePassword(event.target.value)} required type="password" value={deletePassword} />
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
          </>
        )}
      </div>
    </DashboardShell>
  );
}
