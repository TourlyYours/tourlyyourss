import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface AgencyPackage {
  id: number;
  title: string;
  feature_tags?: string[];
  contact_link?: string | null;
}

interface AgencyDetail {
  id: number;
  agency_name: string;
  province: string | null;
  region?: string | null;
  description: string | null;
  match_percent?: number;
  cosine_similarity?: number;
  overlap_percent?: number;
  budget_fit?: 'within_budget' | 'over_budget' | 'unknown';
  phone?: string | null;
  website?: string | null;
  facebook_url?: string | null;
  instagram_url?: string | null;
  contact_link?: string | null;
  packages: AgencyPackage[];
}

interface AgencyDetailResponse {
  agency: AgencyDetail;
}

function Icon({ children }: { children: React.ReactNode }) {
  return <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">{children}</svg>;
}

function ContactIcon({ type }: { type: string }) {
  if (type === 'phone') {
    return <Icon><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.66 2.62a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.46-1.23a2 2 0 0 1 2.11-.45c.84.32 1.72.54 2.62.66A2 2 0 0 1 22 16.92z" /></Icon>;
  }
  if (type === 'globe') {
    return <Icon><circle cx="12" cy="12" r="10" /><path d="M2 12h20" /><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" /></Icon>;
  }
  if (type === 'facebook') {
    return <Icon><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" /></Icon>;
  }
  return <Icon><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></Icon>;
}

function budgetFitLabel(value?: 'within_budget' | 'over_budget' | 'unknown') {
  if (value === 'within_budget') return 'Within budget';
  if (value === 'over_budget') return 'Over budget';
  return 'Budget unknown';
}

export function TravelerAgencyDetailPage() {
  const { agencyId } = useParams();
  const [agency, setAgency] = useState<AgencyDetail | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    void api.get<AgencyDetailResponse>(`/api/v1/traveler/agencies/${agencyId}`)
      .then((response) => setAgency(response.data.agency))
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [agencyId]);

  const contactItems = [
    { target: 'contact_link', label: 'Primary Contact', value: agency?.contact_link, icon: 'mail' },
    { target: 'phone', label: 'Phone / Viber', value: agency?.phone, icon: 'phone' },
    { target: 'website', label: 'Website', value: agency?.website, icon: 'globe' },
    { target: 'facebook', label: 'Facebook Page', value: agency?.facebook_url, icon: 'facebook' },
  ].filter((item) => Boolean(item.value));

  const requestContact = async (target: string) => {
    if (!agency) return;
    try {
      setError(null);
      const response = await api.post<{ message: string; redirect_url: string }>(`/api/v1/traveler/agencies/${agency.id}/contact`, { target });
      setStatus(response.data.message);
      window.open(response.data.redirect_url, '_blank', 'noopener,noreferrer');
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  const matchPercent = agency?.match_percent ?? 0;
  const subtitle = agency?.description?.trim()
    ? (agency.province ? `Verified travel specialist in ${agency.province}` : 'Verified CALABARZON travel agency')
    : `Verified travel specialist in ${agency?.province || 'CALABARZON'}`;

  return (
    <DashboardShell eyebrow="Agency Discovery" title={agency?.agency_name || 'Travel Agency'}>
      {!agency && !error ? (
        <div className="ty-page traveler-agency-detail-page">
          <div className="ty-skeleton" style={{ height: '72px', borderRadius: '10px' }} />
          <div className="traveler-agency-detail-layout">
            <div className="traveler-agency-detail-main">
              <div className="ty-skeleton" style={{ height: '140px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '160px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '80px', borderRadius: '1rem' }} />
            </div>
            <div className="traveler-agency-detail-aside">
              <div className="ty-skeleton" style={{ height: '200px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '80px', borderRadius: '1rem' }} />
            </div>
          </div>
        </div>
      ) : (
        <div className="ty-page traveler-agency-detail-page">
          <section className="traveler-agency-detail-header">
            <div className="traveler-agency-detail-title-row">
              <Link className="traveler-agency-detail-back" to="/traveler/agencies">
                <Icon><path d="M15 18 9 12l6-6" /></Icon>
              </Link>
              <div>
                <h1 className="traveler-agency-detail-title">{agency?.agency_name}</h1>
                <p className="traveler-agency-detail-subtitle">{subtitle}</p>
              </div>
            </div>

            <span className="traveler-agency-detail-match">
              <Icon><path d="m12 3-1.9 3.9L6 8.1l3 3-.7 4.2L12 13l3.7 2.3-.7-4.2 3-3-4.1-1.2Z" /></Icon>
              {matchPercent}% match
            </span>
          </section>

          <div className="traveler-agency-detail-layout">
            <div className="traveler-agency-detail-main">
              <article className="ty-card traveler-agency-detail-card">
                <div className="traveler-agency-detail-profile">
                  <span className="traveler-agency-detail-avatar">
                    {(agency?.agency_name || 'A').slice(0, 1).toUpperCase()}
                  </span>
                  <div>
                    <p className="traveler-agency-detail-profile-meta">
                      <Icon><path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" /><circle cx="12" cy="11" r="2.5" /></Icon>
                      {agency?.province || 'CALABARZON'}, {agency?.region || 'CALABARZON'}
                    </p>
                    <p className="traveler-agency-detail-profile-count">
                      {agency?.packages.length || 0} published package{agency && agency.packages.length === 1 ? '' : 's'} · {matchPercent}% cosine match
                    </p>
                  </div>
                </div>
                <p className="traveler-agency-detail-desc">
                  {agency?.description || 'This agency offers curated travel packages with flexible options for solo travelers, groups, and weekend explorers.'}
                </p>
                <p className="traveler-agency-detail-profile-count">
                  {agency?.overlap_percent ?? 0}% destination overlap · {budgetFitLabel(agency?.budget_fit)}
                </p>
              </article>

              <article className="ty-card traveler-agency-detail-card">
                <h3 className="traveler-agency-detail-packages-heading">
                  <Icon><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><path d="m3.3 7 8.7 5 8.7-5" /></Icon>
                  Available Packages ({agency?.packages.length || 0})
                </h3>

                <div className="traveler-agency-detail-pkg-list">
                  {agency && agency.packages.length > 0 ? agency.packages.map((pkg, index) => (
                    <div className="traveler-agency-detail-pkg-item" key={pkg.id}>
                      <span className="traveler-agency-detail-pkg-num">{index + 1}</span>
                      <p className="traveler-agency-detail-pkg-title">{pkg.title}</p>
                    </div>
                  )) : <p style={{ fontSize: '0.875rem', color: '#64748b' }}>No published packages available yet.</p>}
                </div>
              </article>

              <div className="traveler-agency-detail-warning">
                <p className="traveler-agency-detail-warning-heading">
                  <Icon><circle cx="12" cy="12" r="10" /><path d="M12 8v4" /><path d="M12 16h.01" /></Icon>
                  All arrangements happen outside TourlyYours
                </p>
                <p>
                  TourlyYours does not handle bookings, payments, or reservations. Use the contact links below to communicate directly with this agency. We are not responsible for transactions made outside the platform.
                </p>
              </div>
            </div>

            <aside className="traveler-agency-detail-aside">
              <article className="ty-card traveler-agency-detail-card" id="contact-links">
                <h3 className="traveler-agency-detail-sideheading">Contact This Agency</h3>
                <div className="traveler-agency-contact-list">
                  {contactItems.length > 0 ? contactItems.map((item) => (
                    <button className="traveler-agency-contact-btn" key={item.label} onClick={() => void requestContact(item.target)} type="button">
                      <div className="traveler-agency-contact-btn-inner">
                        <span className="traveler-agency-contact-icon">
                          <ContactIcon type={item.icon} />
                        </span>
                        <div>
                          <p className="traveler-agency-contact-label">{item.label}</p>
                          <p className="traveler-agency-contact-value">{item.value}</p>
                        </div>
                      </div>
                      <span className="traveler-agency-contact-btn-arrow">
                        <Icon><path d="M14 3h7v7" /><path d="M10 14 21 3" /><path d="M21 14v7h-7" /><path d="M3 10 14 21" /></Icon>
                      </span>
                    </button>
                  )) : <p style={{ fontSize: '0.875rem', color: '#64748b' }}>No contact links available yet.</p>}
                </div>
              </article>

              <p className="traveler-agency-trust-note">
                This agency has been verified by TourlyYours administrators. Contact links are reviewed for accuracy.
              </p>

              <article className="fact-card traveler-agency-detail-tips">
                <h3 className="traveler-agency-detail-sideheading">Quick Agency Tips</h3>
                <p className="panel-copy traveler-agency-detail-sidecopy">
                  Compare 2-3 agencies before deciding, then message the one that best fits your route and budget.
                </p>
                <div className="inner">
                  <p style={{ fontSize: '0.9rem', fontWeight: 700, color: '#475569' }}>Checklist</p>
                  <ul>
                    <li>Confirm inclusions and exclusions.</li>
                    <li>Ask if dates are flexible.</li>
                    <li>Request the final all-in cost.</li>
                  </ul>
                </div>
                <div className="traveler-agency-detail-sideactions">
                  <Link className="ty-btn-primary" to="/traveler/agencies">Compare Other Agencies</Link>
                  <Link className="ty-btn-secondary" to="/traveler/itineraries">Open My Itineraries</Link>
                </div>
              </article>
            </aside>
          </div>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}
        </div>
      )}
    </DashboardShell>
  );
}
