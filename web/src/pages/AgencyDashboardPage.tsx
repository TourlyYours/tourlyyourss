import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface AgencyDashboard {
  state: 'approved' | 'verifying' | 'registration_required';
  agency_profile: {
    agency_name?: string;
    verification_status?: string;
  };
  stats: Record<string, number | string> | null;
  monthly_referrals: Record<string, number> | null;
}

const metricCards = [
  {
    key: 'active_packages',
    label: 'Active Packages',
    trend: '+8%',
    trendNote: 'vs last month',
    icon: (
      <svg aria-hidden="true" className="agency-metric-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
        <path d="M6 8h12M6 12h12M6 16h7" />
        <rect x="4" y="5" width="16" height="14" rx="2" />
      </svg>
    ),
  },
  {
    key: 'referrals',
    label: 'Total Referrals',
    trend: '+15%',
    trendNote: 'vs last month',
    icon: (
      <svg aria-hidden="true" className="agency-metric-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
      </svg>
    ),
  },
  {
    key: 'profile_views',
    label: 'Profile Views',
    trend: '+22%',
    trendNote: 'vs last month',
    icon: (
      <svg aria-hidden="true" className="agency-metric-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
        <path d="M3 17 9 11l4 4 7-7" />
        <path d="M14 8h6v6" />
      </svg>
    ),
  },
];

function ChartBars({ data }: { data: Record<string, number> }) {
  const values = Object.values(data);
  const maxValue = Math.max(...values, 1);

  return (
    <div className="agency-chart-shell">
      {Object.entries(data).map(([month, value]) => (
        <div key={month} className="agency-chart-column">
          <div className="agency-chart-track">
            <div className="agency-chart-bar" style={{ height: `${Math.max((value / maxValue) * 220, value > 0 ? 18 : 0)}px` }} />
          </div>
          <span>{month}</span>
        </div>
      ))}
    </div>
  );
}

export function AgencyDashboardPage() {
  const [data, setData] = useState<AgencyDashboard | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    void api
      .get<AgencyDashboard>('/api/v1/agency/dashboard')
      .then((response) => setData(response.data))
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  return (
    <DashboardShell eyebrow="Agency Workspace" title="Agency Dashboard">
      {!data ? (
        error ? (
          <div className="ty-page agency-dashboard-page">
            <section className="ty-card">{error}</section>
          </div>
        ) : (
          <div className="ty-page agency-dashboard-page">
            <div className="ty-skeleton" style={{ height: '152px', borderRadius: '1.6rem' }} />
            <section className="agency-kpi-grid">
              {[0, 1, 2].map((i) => (
                <div className="ty-skeleton" key={i} style={{ height: '118px', borderRadius: '1.3rem' }} />
              ))}
            </section>
            <div className="ty-skeleton" style={{ height: '360px', borderRadius: '1.6rem' }} />
          </div>
        )
      ) : (
        <div className="ty-page agency-dashboard-page">
          <section className="traveler-itineraries-hero agency-dashboard-hero">
            <div>
              <p className="traveler-itineraries-kicker">Agency Workspace</p>
              <h1>Agency Dashboard</h1>
              <p>Overview of your agency performance, traveler reach, and referral activity across the platform.</p>
            </div>
          </section>

          {data.stats ? (
          <>
            <section className="agency-kpi-grid">
              {metricCards.map((card) => (
                <article className="agency-kpi-card" key={card.key}>
                  <div className="agency-kpi-copy">
                    <p className="agency-kpi-label">{card.label}</p>
                    <p className="agency-kpi-value">{Number(data.stats?.[card.key] ?? 0).toLocaleString()}</p>
                    <p className="agency-kpi-trend">
                      <span>{card.trend}</span>
                      <strong>{card.trendNote}</strong>
                    </p>
                  </div>
                  <span className="agency-kpi-badge">{card.icon}</span>
                </article>
              ))}
            </section>

            <section className="ty-card agency-chart-card">
              <div className="agency-chart-head">
                <div>
                  <h2 className="ty-section-title">Monthly Referrals</h2>
                  <p className="ty-page-subtitle">Travelers directed to your contact links</p>
                </div>
              </div>
              <ChartBars data={data.monthly_referrals || { Jan: 0, Feb: 0, Mar: 0, Apr: 0, May: 0, Jun: 0 }} />
            </section>
          </>
        ) : (
          <section className="ty-card agency-setup-card">
            <div>
              <h2 className="ty-section-title">
                {data.state === 'verifying'
                  ? 'Verification is still under review.'
                  : 'Registration details are still required.'}
              </h2>
              <p className="ty-page-subtitle">
                Complete the verification flow so your agency can publish packages and receive traveler referrals.
              </p>
            </div>
            <div className="agency-setup-actions">
              <Link className="ty-btn-primary" to="/agency/verification">
                Continue verification
              </Link>
              <Link className="ty-btn-secondary" to="/agency/profile">
                Review profile
              </Link>
            </div>
          </section>
          )}
        </div>
      )}
    </DashboardShell>
  );
}
