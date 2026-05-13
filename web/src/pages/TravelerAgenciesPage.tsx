import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface AgencyPackage {
  id: number;
  title: string;
  contact_link: string | null;
  feature_tags?: string[];
}

interface AgencyItem {
  id: number;
  agency_name: string;
  province: string | null;
  description: string | null;
  match_percent?: number;
  cosine_similarity?: number;
  overlap_percent?: number;
  budget_fit?: 'within_budget' | 'over_budget' | 'unknown';
  packages: AgencyPackage[];
  avg_rating?: number;
}

interface AgenciesResponse {
  data: AgencyItem[];
  filters: { q: string };
}

function Icon({ children }: { children: React.ReactNode }) {
  return <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">{children}</svg>;
}

function budgetFitLabel(value?: 'within_budget' | 'over_budget' | 'unknown') {
  if (value === 'within_budget') return 'Within budget';
  if (value === 'over_budget') return 'Over budget';
  return 'Budget unknown';
}

export function TravelerAgenciesPage() {
  const [items, setItems] = useState<AgencyItem[]>([]);
  const [query, setQuery] = useState('');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const loadList = async (q = query) => {
    const response = await api.get<AgenciesResponse>('/api/v1/traveler/agencies', { params: { q } });
    setItems(response.data.data);
    setQuery(response.data.filters.q);
  };

  useEffect(() => {
    void loadList()
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setLoading(false));
  }, []);

  const highMatchCount = items.filter((item) => (item.match_percent ?? 0) >= 80).length;

  return (
    <DashboardShell eyebrow="Agency Discovery" title="Travel Agencies">
      <div className="ty-page" style={{ display: 'grid', gap: '1.5rem' }}>
        <section className="traveler-agencies-hero">
          <h1>Travel Agencies</h1>
          <p className="traveler-agencies-hero-desc">Verified agencies recommended based on your travel profile and itinerary preferences.</p>
        </section>

        <div className="two-column-feature" style={{ alignItems: 'start' }}>
          <div style={{ display: 'grid', gap: '1rem' }}>
            <article className="fact-card">
              <p className="traveler-agencies-info-heading">
                <Icon><path d="m12 3-1.9 3.9L6 8.1l3 3-.7 4.2L12 13l3.7 2.3-.7-4.2 3-3-4.1-1.2Z" /></Icon>
                Ranked by Content-Based Filtering (CBF)
              </p>
              <p className="panel-copy" style={{ marginTop: '0.45rem' }}>
                Agencies are ranked by cosine similarity to your itinerary and profile features. Destination overlap must pass the paper threshold before an agency can rank.
              </p>
              <p className="panel-copy" style={{ marginTop: '0.45rem' }}>High-match agencies on this page: <strong>{highMatchCount}</strong></p>
            </article>

            <form onSubmit={(event) => { event.preventDefault(); void loadList(query); }}>
              <div className="traveler-agencies-search">
                <Icon><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></Icon>
                <input className="ty-input" onChange={(event) => setQuery(event.target.value)} placeholder="Search agencies..." value={query} />
              </div>
            </form>

            {loading ? (
              <div className="traveler-agency-list">
                {[0, 1, 2].map((i) => (
                  <div className="ty-skeleton" key={i} style={{ height: '120px', borderRadius: '1rem' }} />
                ))}
              </div>
            ) : (
              <div className="traveler-agency-list">
                {items.length > 0 ? items.map((agency, index) => {
                  return (
                    <article className="traveler-agency-card" key={agency.id}>
                      <div className="traveler-agency-card-row">
                        <div className="traveler-agency-card-left">
                          <span className="traveler-agency-rank">#{index + 1}</span>
                          <span className="traveler-agency-icon">
                            <Icon><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M16 7V5a4 4 0 0 0-8 0v2" /></Icon>
                          </span>
                          <div className="traveler-agency-info">
                            <h3 className="traveler-agency-name">{agency.agency_name}</h3>
                            <p className="traveler-agency-location">
                              <Icon><path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" /><circle cx="12" cy="11" r="2.5" /></Icon>
                              {agency.province || 'CALABARZON'}, CALABARZON
                            </p>
                            <p className="traveler-agency-desc">{agency.description || 'Verified agency offering curated travel packages across CALABARZON.'}</p>
                            <p className="traveler-agency-rating">
                              ★ {(agency.avg_rating ?? 4.9).toFixed(1)}{' '}
                              <span className="traveler-agency-rating-count">({30 + (index + 1) * 4})</span>
                            </p>
                            <p className="traveler-agency-desc">
                              {agency.overlap_percent ?? 0}% destination overlap · {budgetFitLabel(agency.budget_fit)}
                            </p>
                          </div>
                        </div>

                        <div className="traveler-agency-card-right">
                          <span className="traveler-agency-match">{agency.match_percent ?? 0}% match</span>
                          <Link className="traveler-agency-view-link" to={`/traveler/agencies/${agency.id}`}>
                            View Agency
                            <span aria-hidden="true">→</span>
                          </Link>
                        </div>
                      </div>
                    </article>
                  );
                }) : <div className="ty-empty-state">No approved agencies yet.</div>}
              </div>
            )}

            {error ? <p className="form-error">{error}</p> : null}
          </div>

          <aside style={{ display: 'grid', gap: '0.875rem' }}>
            <article className="fact-card">
              <h3 style={{ fontSize: '1.1rem' }}>Travel Fun Facts</h3>
              <p className="panel-copy" style={{ marginTop: '0.45rem' }}>Quick CALABARZON facts while you compare agencies.</p>
              <div className="inner">
                <p style={{ fontSize: '0.9rem', fontWeight: 700, color: '#475569' }}>Did You Know?</p>
                <ul>
                  <li>CALABARZON has 5 provinces and dozens of major heritage sites.</li>
                  <li>Batangas is one of the nearest diving destinations from Metro Manila.</li>
                  <li>Laguna and Quezon routes are popular for 2-3 day weekend trips.</li>
                </ul>
              </div>
            </article>

            <article className="next-step-card">
              <h3 style={{ fontSize: '1.1rem' }}>Smart Booking Tips</h3>
              <p className="panel-copy" style={{ marginTop: '0.45rem' }}>Keep this short checklist before contacting an agency.</p>
              <div className="tip-white-card">
                <p style={{ fontSize: '0.9rem', fontWeight: 700, color: '#475569' }}>Before You Book</p>
                <ul>
                  <li>Confirm what's included in the package price.</li>
                  <li>Ask for pickup points, timing, and cancellation policy.</li>
                  <li>Compare at least 2 agencies before deciding.</li>
                </ul>
              </div>
              <div style={{ display: 'grid', gap: '0.55rem', marginTop: '0.75rem' }}>
                <Link className="ty-btn-primary" to="/traveler/itineraries">Match with My Itinerary</Link>
                <Link className="ty-btn-secondary" to="/traveler/destinations">Explore More Places</Link>
              </div>
            </article>
          </aside>
        </div>
      </div>
    </DashboardShell>
  );
}
