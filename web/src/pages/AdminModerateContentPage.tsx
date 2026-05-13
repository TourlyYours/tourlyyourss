import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface ModerateContentResponse {
  stats: Record<string, Record<string, number>>;
  recent_actions: Array<{ category: string; name: string; status: string; time: string }>;
}

function Icon({ children }: { children: React.ReactNode }) {
  return <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">{children}</svg>;
}

const cardMeta = [
  { key: 'itineraries', title: 'Itinerary Moderation', copy: 'Review community-submitted travel itineraries for accuracy, completeness, and guideline compliance before publishing.', href: '/admin/moderation/itineraries', icon: <><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 7h8M8 11h8M8 15h5" /></> },
  { key: 'destinations', title: 'Destination Moderation', copy: 'Evaluate user-submitted destination entries including photos, descriptions, geolocation, and category classification.', href: '/admin/moderation/destinations', icon: <><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></> },
  { key: 'agencies', title: 'Agency Verification', copy: 'Verify travel agency registrations by reviewing business details, uploaded documents, and contact information.', href: '/admin/agency-verification', icon: <><rect x="3" y="6" width="18" height="14" rx="2" /><path d="M7 6V4h10v2M8 11h8M8 15h5" /></> },
];

export function AdminModerateContentPage() {
  const [data, setData] = useState<ModerateContentResponse | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    void api.get<ModerateContentResponse>('/api/v1/admin/moderate-content').then((response) => setData(response.data)).catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  return (
    <DashboardShell eyebrow="Admin Overview" title="Moderate Content">
      {!data ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '104px', borderRadius: '1.4rem' }} />
            <section className="moderation-grid">
              {[0, 1, 2].map((index) => (
                <div className="ty-skeleton" key={index} style={{ height: '292px', borderRadius: '1.2rem' }} />
              ))}
            </section>
            <div className="ty-skeleton" style={{ height: '236px', borderRadius: '1.25rem' }} />
          </div>
        )
      ) : (
        <div className="dashboard-stack">
          <AdminPageHero
            description="Select a moderation category to review pending submissions."
            kicker="Admin Overview"
            title="Moderate Content"
          />

          <section className="moderation-grid">
            {cardMeta.map((card) => {
              const counts = data.stats[card.key] ?? { pending: 0, approved: 0, rejected: 0 };
              return (
                <article className="moderation-card" key={card.key}>
                  <div className="moderation-icon"><Icon>{card.icon}</Icon></div>
                  <h2 style={{ marginTop: '0.75rem', fontSize: '1.3rem', fontWeight: 600, lineHeight: 1.2 }}>{card.title}</h2>
                  <p className="panel-copy" style={{ marginTop: '0.55rem', fontSize: '0.9rem' }}>{card.copy}</p>
                  <div className="mini-status-grid">
                    <span className="mini-status pending"><strong>{counts.pending}</strong>Pending</span>
                    <span className="mini-status approved"><strong>{counts.approved}</strong>Approved</span>
                    <span className="mini-status rejected"><strong>{counts.rejected}</strong>Rejected</span>
                  </div>
                  <Link className="ty-btn-primary" style={{ marginTop: '0.85rem', width: '100%' }} to={card.href}>Open Queue</Link>
                </article>
              );
            })}
          </section>

          <section className="recent-action-board">
            <div style={{ borderBottom: '1px solid #f1f5f9', padding: '0.9rem 1rem' }}>
              <h2 style={{ fontSize: '1.1rem', fontWeight: 700, color: '#0f172a' }}>Recent Moderation Actions</h2>
            </div>
            <div className="action-list">
              {data.recent_actions.length > 0 ? data.recent_actions.map((action, index) => {
                const normalized = action.status.toLowerCase();
                const kind = normalized.includes('approved') ? 'approved' : normalized.includes('rejected') ? 'rejected' : 'pending';
                return (
                  <div className="action-row" key={`${action.name}-${index}`}>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', fontSize: '0.82rem' }}>
                      <span className={`status-badge ${kind}`}>{action.status}</span>
                      <span className="ty-chip">{action.category}</span>
                      <span style={{ fontWeight: 500, color: '#334155' }}>{action.name}</span>
                    </div>
                    <span style={{ fontSize: '0.78rem', color: '#64748b' }}>{new Date(action.time).toLocaleString()}</span>
                  </div>
                );
              }) : <div className="action-row"><span style={{ color: '#64748b' }}>No recent actions.</span></div>}
            </div>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
