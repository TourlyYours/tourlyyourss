import { useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import { loadAdminDashboardData, readCachedAdminDashboardData, type AdminDashboardData } from '../lib/adminDashboard';

type TrendEntry = {
  label: string;
  value: number;
};

function Icon({ children, className }: { children: React.ReactNode; className?: string }) {
  return (
    <svg className={className} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function toTrendEntries(series: Record<string, number>): TrendEntry[] {
  return Object.entries(series).map(([label, value]) => ({ label, value }));
}

function formatRelativeTime(value: string) {
  const parsed = new Date(value);
  if (Number.isNaN(parsed.getTime())) {
    return value;
  }

  const diffMs = Date.now() - parsed.getTime();
  const diffHours = Math.max(1, Math.floor(diffMs / (1000 * 60 * 60)));

  if (diffHours < 24) {
    return `${diffHours} hour${diffHours === 1 ? '' : 's'} ago`;
  }

  const diffDays = Math.floor(diffHours / 24);
  return `${diffDays} day${diffDays === 1 ? '' : 's'} ago`;
}

function describeMonthlyDelta(series: Record<string, number>, zeroText: string, positiveSuffix: string) {
  const values = Object.values(series);
  if (values.length < 2) {
    return zeroText;
  }

  const delta = values[values.length - 1] - values[values.length - 2];
  if (delta <= 0) {
    return zeroText;
  }

  return `+${delta} ${positiveSuffix}`;
}

function LineTrendChart({ data }: { data: TrendEntry[] }) {
  const chartWidth = 640;
  const chartHeight = 280;
  const padding = { top: 16, right: 18, bottom: 32, left: 40 };
  const maxValue = Math.max(...data.map((item) => item.value), 1);
  const innerWidth = chartWidth - padding.left - padding.right;
  const innerHeight = chartHeight - padding.top - padding.bottom;
  const stepX = data.length > 1 ? innerWidth / (data.length - 1) : innerWidth;
  const gridValues = Array.from({ length: 6 }, (_, index) => Math.round((maxValue / 5) * (5 - index)));

  const points = data.map((item, index) => {
    const x = padding.left + stepX * index;
    const y = padding.top + innerHeight - (item.value / maxValue) * innerHeight;
    return { ...item, x, y };
  });

  const path = points.map((point, index) => `${index === 0 ? 'M' : 'L'} ${point.x} ${point.y}`).join(' ');
  const areaPath = `${path} L ${points[points.length - 1]?.x ?? padding.left} ${chartHeight - padding.bottom} L ${points[0]?.x ?? padding.left} ${chartHeight - padding.bottom} Z`;

  return (
    <div className="admin-dashboard-chart-stage">
      <svg aria-label="User growth trend" className="admin-dashboard-chart-svg" viewBox={`0 0 ${chartWidth} ${chartHeight}`}>
        <defs>
          <linearGradient id="admin-dashboard-line-gradient" x1="0" x2="0" y1="0" y2="1">
            <stop offset="0%" stopColor="rgba(53, 98, 219, 0.24)" />
            <stop offset="100%" stopColor="rgba(53, 98, 219, 0)" />
          </linearGradient>
        </defs>
        {gridValues.map((value, index) => {
          const y = padding.top + (innerHeight / 5) * index;
          return (
            <g key={value}>
              <line className="admin-dashboard-grid-line" x1={padding.left} x2={chartWidth - padding.right} y1={y} y2={y} />
              <text className="admin-dashboard-axis-label" textAnchor="end" x={padding.left - 10} y={y + 4}>
                {value}
              </text>
            </g>
          );
        })}

        <path className="admin-dashboard-area-fill" d={areaPath} />
        <path className="admin-dashboard-line-main" d={path} />

        {points.map((point) => (
          <g key={point.label}>
            <circle className="admin-dashboard-point-halo" cx={point.x} cy={point.y} r="8" />
            <circle className="admin-dashboard-point" cx={point.x} cy={point.y} r="3.5" />
          </g>
        ))}

        {points.map((point) => (
          <text key={`${point.label}-axis`} className="admin-dashboard-axis-label" textAnchor="middle" x={point.x} y={chartHeight - 8}>
            {point.label}
          </text>
        ))}
      </svg>
    </div>
  );
}

function BarTrendChart({ data }: { data: TrendEntry[] }) {
  const chartWidth = 640;
  const chartHeight = 280;
  const padding = { top: 16, right: 18, bottom: 32, left: 40 };
  const maxValue = Math.max(...data.map((item) => item.value), 1);
  const innerWidth = chartWidth - padding.left - padding.right;
  const innerHeight = chartHeight - padding.top - padding.bottom;
  const slotWidth = innerWidth / Math.max(data.length, 1);
  const barWidth = Math.min(58, slotWidth * 0.58);
  const gridValues = Array.from({ length: 6 }, (_, index) => Math.round((maxValue / 5) * (5 - index)));

  return (
    <div className="admin-dashboard-chart-stage">
      <svg aria-label="Destination submission trend" className="admin-dashboard-chart-svg" viewBox={`0 0 ${chartWidth} ${chartHeight}`}>
        {gridValues.map((value, index) => {
          const y = padding.top + (innerHeight / 5) * index;
          return (
            <g key={value}>
              <line className="admin-dashboard-grid-line" x1={padding.left} x2={chartWidth - padding.right} y1={y} y2={y} />
              <text className="admin-dashboard-axis-label" textAnchor="end" x={padding.left - 10} y={y + 4}>
                {value}
              </text>
            </g>
          );
        })}

        {data.map((item, index) => {
          const height = maxValue === 0 ? 0 : (item.value / maxValue) * innerHeight;
          const x = padding.left + slotWidth * index + (slotWidth - barWidth) / 2;
          const y = padding.top + innerHeight - height;

          return (
            <g key={item.label}>
              <rect className="admin-dashboard-bar" height={height} rx="10" width={barWidth} x={x} y={y} />
              <text className="admin-dashboard-axis-label" textAnchor="middle" x={x + barWidth / 2} y={chartHeight - 8}>
                {item.label}
              </text>
            </g>
          );
        })}
      </svg>
    </div>
  );
}

const statCards = [
  {
    key: 'travelers',
    label: 'Total Travelers',
    kind: 'blue',
    meta: (data: AdminDashboardData) => describeMonthlyDelta(data.user_growth, 'Stable this month', 'this month'),
    icon: <><circle cx="8" cy="9" r="3" /><circle cx="16" cy="9" r="3" /><path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10" /></>,
  },
  {
    key: 'registered_agencies',
    label: 'Registered Agencies',
    kind: 'violet',
    meta: (data: AdminDashboardData) => `+${data.stats.pending_agencies ?? 0} pending`,
    icon: <><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5h8v2M7 12h10" /></>,
  },
  {
    key: 'approved_destinations',
    label: 'Approved Destinations',
    kind: 'green',
    meta: (data: AdminDashboardData) => describeMonthlyDelta(data.destination_submissions, 'No new submissions', 'submissions this month'),
    icon: <><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></>,
  },
  {
    key: 'pending_reviews',
    label: 'Pending Reviews',
    kind: 'amber',
    meta: () => 'Needs attention',
    icon: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
  },
] as const;

export function AdminDashboardPage() {
  const cachedDashboardData = readCachedAdminDashboardData();
  const [data, setData] = useState<AdminDashboardData | null>(cachedDashboardData);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;

    void loadAdminDashboardData()
      .then((payload) => {
        if (cancelled) {
          return;
        }

        setData(payload);
        setError(null);
      })
      .catch(() => {
        if (!cancelled && !cachedDashboardData) {
          setError('Unable to load admin dashboard.');
        }
      });

    return () => {
      cancelled = true;
    };
  }, []);

  const userGrowthData = useMemo(() => toTrendEntries(data?.user_growth ?? {}), [data]);
  const destinationData = useMemo(() => toTrendEntries(data?.destination_submissions ?? {}), [data]);
  const alertItems = useMemo(() => {
    if (!data) {
      return [];
    }

    return [
      {
        kind: 'amber',
        title: `${data.stats.pending_agencies ?? 0} Agencies Pending`,
        text: 'Awaiting identity verification',
      },
      {
        kind: 'blue',
        title: `${(data.stats.pending_destinations ?? 0) + (data.stats.pending_itineraries ?? 0)} Submissions Pending`,
        text: 'Awaiting moderation',
      },
      {
        kind: 'rose',
        title: `${data.stats.flagged_reviews ?? 0} Reports / Review Alerts`,
        text: 'Check reports and logs for escalations',
      },
    ];
  }, [data]);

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
        <div className="dashboard-stack admin-dashboard-redesign">
          <AdminPageHero
            description="Track moderation health, queue pressure, and platform activity across travelers, agencies, and destination submissions."
            kicker="Admin API Surface"
            title="Dashboard Overview"
          />

          <section className="admin-dashboard-metrics">
            {statCards.map((stat) => {
              return (
                <article className={`admin-dashboard-stat is-${stat.kind}`} key={stat.key}>
                  <span className="admin-dashboard-stat-badge">
                    <Icon className="admin-dashboard-stat-badge-icon">{stat.icon}</Icon>
                  </span>
                  <div className="admin-dashboard-stat-body">
                    <p className="admin-dashboard-stat-number">{(data.stats[stat.key] ?? 0).toLocaleString()}</p>
                    <p className="admin-dashboard-stat-title">{stat.label}</p>
                    <p className="admin-dashboard-stat-note">{stat.meta(data)}</p>
                  </div>
                </article>
              );
            })}
          </section>

          <section className="admin-dashboard-chart-grid">
            <article className="admin-dashboard-card admin-dashboard-chart-card">
              <div className="admin-dashboard-card-head">
                <div>
                  <h2>User Growth</h2>
                  <p>Total registered users over time</p>
                </div>
                <span className="admin-dashboard-range-pill">Last 7 months</span>
              </div>
              <LineTrendChart data={userGrowthData} />
            </article>

            <article className="admin-dashboard-card admin-dashboard-chart-card">
              <div className="admin-dashboard-card-head">
                <div>
                  <h2>Destination Submissions</h2>
                  <p>Destination records created per month</p>
                </div>
                <span className="admin-dashboard-range-pill">Last 7 months</span>
              </div>
              <BarTrendChart data={destinationData} />
            </article>
          </section>

          <section className="admin-dashboard-bottom-grid">
            <article className="admin-dashboard-card admin-dashboard-activity-card">
              <div className="admin-dashboard-card-head">
                <div>
                  <h2>Recent Activity</h2>
                  <p>Latest moderation and submission actions across the platform</p>
                </div>
                <Link className="admin-dashboard-inline-link" to="/admin/reports-logs">View all</Link>
              </div>

              <div className="admin-dashboard-activity-list">
                {data.recent_activity.map((item) => (
                  <div className="admin-dashboard-activity-item" key={`${item.text}-${item.time}`}>
                    <span className="admin-dashboard-activity-dot">
                      <Icon className="admin-dashboard-activity-dot-icon">
                        <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" />
                        <circle cx="12" cy="10" r="2.5" />
                      </Icon>
                    </span>
                    <div className="admin-dashboard-activity-copy">
                      <p>{item.text}</p>
                      <time>{formatRelativeTime(item.time)}</time>
                    </div>
                  </div>
                ))}
              </div>
            </article>

            <article className="admin-dashboard-card admin-dashboard-alerts-card">
              <div className="admin-dashboard-card-head">
                <div>
                  <h2>System Alerts</h2>
                  <p>Queues that need immediate review</p>
                </div>
              </div>

              <div className="admin-dashboard-alert-list">
                {alertItems.map((item) => (
                  <div className={`admin-dashboard-alert-item is-${item.kind}`} key={item.title}>
                    <p>{item.title}</p>
                    <span>{item.text}</span>
                  </div>
                ))}
              </div>

              <div className="admin-dashboard-alert-footer">
                <Link className="ty-btn-primary" to="/admin/moderate-content">
                  Review Pending Items
                </Link>
              </div>
            </article>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
