import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import { api } from '../lib/api';

interface AdminDashboard {
  stats: Record<string, number>;
  user_growth: Record<string, number>;
  destination_submissions: Record<string, number>;
  recent_activity: Array<{ text: string; time: string }>;
}

function ChartBars({ data }: { data: Record<string, number> }) {
  const entries = Object.entries(data);
  const maxValue = Math.max(...Object.values(data), 1);

  return (
    <div className="mini-chart chart-surface">
      {entries.map(([label, value]) => (
        <div key={label} className="mini-chart-column">
          <div className="mini-chart-bar" style={{ height: `${(value / maxValue) * 100}%` }} />
          <span>{label}</span>
        </div>
      ))}
    </div>
  );
}

function Icon({ children, className, style }: { children: React.ReactNode; className?: string; style?: React.CSSProperties }) {
  return (
    <svg className={className} fill="none" stroke="currentColor" strokeWidth="2" style={style} viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

const statCards = [
  {
    key: 'travelers',
    label: 'Total Travelers',
    meta: '+12 this week',
    metaColor: '#2563eb',
    iconBg: '#dbeafe',
    iconColor: '#2563eb',
    icon: <><circle cx="8" cy="9" r="3" /><circle cx="16" cy="9" r="3" /><path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10" /></>,
  },
  {
    key: 'registered_agencies',
    label: 'Registered Agencies',
    metaKey: 'pending_agencies',
    metaPrefix: '+',
    metaSuffix: ' pending',
    metaColor: '#7c3aed',
    iconBg: '#ede9fe',
    iconColor: '#7c3aed',
    icon: <><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5h8v2M7 12h10" /></>,
  },
  {
    key: 'approved_destinations',
    label: 'Approved Destinations',
    meta: '+5 this month',
    metaColor: '#059669',
    iconBg: '#d1fae5',
    iconColor: '#059669',
    icon: <><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></>,
  },
  {
    key: 'pending_reviews',
    label: 'Pending Reviews',
    meta: 'Needs Attention',
    metaColor: '#f59e0b',
    iconBg: '#fef3c7',
    iconColor: '#d97706',
    icon: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
  },
];

export function AdminDashboardPage() {
  const [data, setData] = useState<AdminDashboard | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    void api
      .get<AdminDashboard>('/api/v1/admin/dashboard')
      .then((response) => setData(response.data))
      .catch(() => setError('Unable to load admin dashboard.'));
  }, []);

  return (
    <DashboardShell eyebrow="Admin API Surface" title="Dashboard Overview">
      {!data ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '136px', borderRadius: '1.5rem' }} />
            <section className="metric-grid metric-grid-four">
              {[0, 1, 2, 3].map((index) => (
                <div className="ty-skeleton" key={index} style={{ height: '148px', borderRadius: '1rem' }} />
              ))}
            </section>
            <section className="dashboard-grid">
              {[0, 1].map((index) => (
                <div className="ty-skeleton" key={index} style={{ height: '340px', borderRadius: '1.25rem' }} />
              ))}
            </section>
            <section className="activity-shell">
              <div className="ty-skeleton" style={{ height: '320px', borderRadius: '1.25rem' }} />
              <div className="ty-skeleton" style={{ height: '320px', borderRadius: '1.25rem' }} />
            </section>
          </div>
        )
      ) : (
        <div className="dashboard-stack">
          <AdminPageHero
            actions={
              <div className="admin-hero-stat-group">
                <span className="admin-hero-stat-pill">
                  <strong>{(data.stats.pending_reviews ?? 0).toLocaleString()}</strong>
                  Pending reviews
                </span>
                <span className="admin-hero-stat-pill">
                  <strong>{(data.stats.pending_agencies ?? 0).toLocaleString()}</strong>
                  Agency queue
                </span>
                <Link className="traveler-itineraries-hero-cta" to="/admin/moderate-content">
                  Review items
                </Link>
              </div>
            }
            description="Track moderation health, queue pressure, and platform activity across travelers, agencies, and destination submissions."
            kicker="Admin API Surface"
            title="Dashboard Overview"
          />

          <section className="metric-grid metric-grid-four">
            {statCards.map((stat) => (
              <article className="metric-card" key={stat.key}>
                <span className="metric-card-icon" style={{ background: stat.iconBg, color: stat.iconColor }}>
                  <Icon>{stat.icon}</Icon>
                </span>
                <div>
                  <p className="metric-card-value" style={{ fontSize: '2.25rem' }}>{(data.stats[stat.key] ?? 0).toLocaleString()}</p>
                  <p className="metric-card-label" style={{ marginTop: '0.25rem', fontSize: '0.9rem' }}>{stat.label}</p>
                  <p className="metric-card-meta" style={{ color: stat.metaColor }}>
                    {stat.meta ?? `${stat.metaPrefix ?? ''}${data.stats[stat.metaKey ?? ''] ?? 0}${stat.metaSuffix ?? ''}`}
                  </p>
                </div>
              </article>
            ))}
          </section>

          <section className="dashboard-grid">
            <article className="chart-card" style={{ padding: '1.25rem' }}>
              <div className="chart-card-head">
                <div>
                  <h2 style={{ fontSize: '2rem', fontWeight: 700, color: '#0f172a' }}>User Growth</h2>
                  <p className="panel-copy" style={{ marginTop: '0.25rem', fontSize: '0.9rem' }}>Total registered users over time</p>
                </div>
                <span className="chart-badge">
                  Last 7 months
                  <svg aria-hidden="true" style={{ width: '0.9rem', height: '0.9rem', color: '#94a3b8' }} viewBox="0 0 20 20" fill="currentColor">
                    <path d="m5.5 7 4.5 5 4.5-5h-9Z" />
                  </svg>
                </span>
              </div>
              <ChartBars data={data.user_growth} />
            </article>

            <article className="chart-card" style={{ padding: '1.25rem' }}>
              <div className="chart-card-head">
                <div>
                  <h2 style={{ fontSize: '2rem', fontWeight: 700, color: '#0f172a' }}>Destination Submissions</h2>
                  <p className="panel-copy" style={{ marginTop: '0.25rem', fontSize: '0.9rem' }}>Community contributions per month</p>
                </div>
                <span className="chart-badge">
                  Last 7 months
                  <svg aria-hidden="true" style={{ width: '0.9rem', height: '0.9rem', color: '#94a3b8' }} viewBox="0 0 20 20" fill="currentColor">
                    <path d="m5.5 7 4.5 5 4.5-5h-9Z" />
                  </svg>
                </span>
              </div>
              <ChartBars data={data.destination_submissions} />
            </article>
          </section>

          <section className="activity-shell">
            <article className="activity-card">
              <div className="activity-card-head">
                <h2 style={{ fontSize: '1.25rem', fontWeight: 700, color: '#0f172a' }}>Recent Activity</h2>
                <Link className="surface-link" to="/admin/reports-logs">View All</Link>
              </div>
              <div className="activity-feed">
                {data.recent_activity.map((item) => (
                  <div className="activity-feed-item" key={`${item.text}-${item.time}`}>
                    <span className="activity-feed-icon">
                      <Icon className="ty-nav-icon">
                        <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" />
                        <circle cx="12" cy="10" r="2.5" />
                      </Icon>
                    </span>
                    <div>
                      <p style={{ fontSize: '0.9rem', fontWeight: 500, color: '#334155' }}>{item.text}</p>
                      <p style={{ marginTop: '0.15rem', fontSize: '0.78rem', color: '#64748b' }}>{item.time}</p>
                    </div>
                  </div>
                ))}
              </div>
            </article>

            <article className="alert-card" style={{ padding: '1rem' }}>
              <h2 style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', fontSize: '1.25rem', fontWeight: 700, color: '#0f172a' }}>
                <Icon className="ty-nav-icon" style={{ color: '#f59e0b' } as React.CSSProperties}>
                  <path d="M12 9v4M12 17h.01" />
                  <path d="M10.3 3.8 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z" />
                </Icon>
                System Alerts
              </h2>
              <div className="alert-block alert-amber">
                <p style={{ fontWeight: 700 }}>{data.stats.pending_agencies ?? 0} Agencies Pending</p>
                <p style={{ marginTop: '0.2rem', fontSize: '0.78rem' }}>Awaiting identity verification</p>
              </div>
              <div className="alert-block alert-blue">
                <p style={{ fontWeight: 700 }}>{(data.stats.pending_destinations ?? 0) + (data.stats.pending_itineraries ?? 0)} Submissions Pending</p>
                <p style={{ marginTop: '0.2rem', fontSize: '0.78rem' }}>Awaiting moderation</p>
              </div>
              <Link className="ty-btn-primary" style={{ marginTop: '0.75rem', width: '100%' }} to="/admin/moderate-content">
                Review Pending Items
              </Link>
            </article>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
