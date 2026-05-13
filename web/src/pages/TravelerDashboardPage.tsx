import { Link } from 'react-router-dom';
import { useEffect, useMemo, useState } from 'react';
import { DashboardShell, type TravelerNotification } from '../components/DashboardShell';
import { useAuth } from '../auth/AuthProvider';
import { api } from '../lib/api';

const DASHBOARD_CACHE_KEY = 'tourlyyours.traveler.dashboard';

interface TravelerDashboard {
  stats: Record<string, number>;
  recent_itineraries: Array<{ id: number; title: string; moderation_status: string; destination_scope?: string | null; total_days?: number | null }>;
  trending_destinations: Array<{ id: number; name: string; province?: string | null; short_description?: string | null; category?: string | null; reviews_count?: number; reviews_avg_rating?: number }>;
  notifications: TravelerNotification[];
}

const statMeta = [
  { key: 'community_itineraries_shared', label: 'Community itineraries shared' },
  { key: 'approved_destinations', label: 'Approved destinations' },
  { key: 'verified_travel_agencies', label: 'Verified travel agencies' },
];

function NavIcon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

const destinationFallbacks = [
  {
    id: -1,
    name: 'Taal Heritage Town Walk',
    province: 'Batangas',
    short_description: 'Culture destination in Taal, Batangas.',
    category: 'culture',
    reviews_count: 0,
    reviews_avg_rating: 0,
  },
  {
    id: -2,
    name: 'Cuenca Food and Farm Route',
    province: 'Batangas',
    short_description: 'Food destination in Cuenca, Batangas.',
    category: 'food',
    reviews_count: 0,
    reviews_avg_rating: 0,
  },
  {
    id: -3,
    name: 'Lobo Coastal Mountain Drive',
    province: 'Batangas',
    short_description: 'Leisure destination in Lobo, Batangas.',
    category: 'leisure',
    reviews_count: 0,
    reviews_avg_rating: 0,
  },
  {
    id: -4,
    name: 'Anilao Diving Coastline',
    province: 'Batangas',
    short_description: 'Beach destination in Mabini, Batangas.',
    category: 'beach',
    reviews_count: 0,
    reviews_avg_rating: 0,
  },
];

export function TravelerDashboardPage() {
  const { user } = useAuth();
  const [data, setData] = useState<TravelerDashboard | null>(() => {
    const raw = window.sessionStorage.getItem(DASHBOARD_CACHE_KEY);

    if (!raw) {
      return null;
    }

    try {
      return JSON.parse(raw) as TravelerDashboard;
    } catch {
      window.sessionStorage.removeItem(DASHBOARD_CACHE_KEY);
      return null;
    }
  });

  useEffect(() => {
    void api.get<TravelerDashboard>('/api/v1/traveler/dashboard').then((response) => {
      setData(response.data);
      window.sessionStorage.setItem(DASHBOARD_CACHE_KEY, JSON.stringify(response.data));
    });
  }, []);

  const firstName = user?.name.split(' ')[0] ?? 'Traveler';
  const featuredDestinations = useMemo(() => {
    const fromApi = data?.trending_destinations ?? [];
    const merged = [...fromApi];

    for (const fallback of destinationFallbacks) {
      if (merged.length >= 4) break;
      merged.push(fallback);
    }

    return merged.slice(0, 4);
  }, [data]);

  return (
    <DashboardShell eyebrow="Traveler Experience" title="Dashboard" travelerNotifications={data?.notifications ?? []}>
      {!data ? (
        <div className="traveler-overview">
          <div className="ty-skeleton" style={{ height: '180px', borderRadius: '12px' }} />
          <div className="traveler-stat-row">
            {[0, 1, 2].map((i) => (
              <div className="traveler-stat-row-item" key={i}>
                <div className="ty-skeleton" style={{ height: '28px', width: '60px', marginBottom: '6px' }} />
                <div className="ty-skeleton" style={{ height: '14px', width: '140px' }} />
              </div>
            ))}
          </div>
          <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '16px' }}>
            <div className="ty-skeleton" style={{ height: '160px', borderRadius: '10px' }} />
            <div className="ty-skeleton" style={{ height: '160px', borderRadius: '10px' }} />
          </div>
        </div>
      ) : (
        <div className="traveler-overview">
          <section className="traveler-hero-card">
            <div className="traveler-hero-copy">
              <p className="traveler-hero-kicker">Good morning</p>
              <h1>{firstName}</h1>
              <p>
                Ready to plan your next CALABARZON adventure? <strong>Travel style: Balanced and Mix</strong>
              </p>
            </div>
            <div className="traveler-hero-actions">
              <Link className="traveler-hero-primary" to="/traveler/itineraries/create">
                <NavIcon>
                  <path d="M12 5v14M5 12h14" />
                </NavIcon>
                Generate New Itinerary
              </Link>
              <Link className="traveler-hero-secondary" to="/traveler/destinations">
                Browse Destinations
              </Link>
            </div>
          </section>

          <section className="traveler-stat-row">
            {statMeta.map((stat) => (
              <div className="traveler-stat-row-item" key={stat.key}>
                <p className="traveler-stat-row-value">{(data.stats[stat.key] ?? 0).toLocaleString()}</p>
                <p className="traveler-stat-row-label">{stat.label}</p>
              </div>
            ))}
          </section>

          <section className="traveler-section">
            <div className="traveler-section-head">
              <h2>My Recent Itineraries</h2>
              <Link to="/traveler/itineraries">View all</Link>
            </div>

            <div className="traveler-recent-grid">
              {data.recent_itineraries.length > 0 ? (
                data.recent_itineraries.slice(0, 2).map((item) => (
                  <Link className="traveler-recent-card" key={item.id} to={`/traveler/itineraries/${item.id}`}>
                    <div className="traveler-recent-head">
                      <h3>{item.title}</h3>
                      <span className="traveler-status-pill">{item.moderation_status === 'approved' ? 'Generated' : 'Saved'}</span>
                    </div>
                    <div className="traveler-detail-list">
                      <div>
                        <NavIcon>
                          <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                          <circle cx="12" cy="11" r="2.5" />
                        </NavIcon>
                        <span>{item.destination_scope || 'CALABARZON'}</span>
                      </div>
                      <div>
                        <NavIcon>
                          <circle cx="12" cy="12" r="9" />
                          <path d="M12 7v5l3 2" />
                        </NavIcon>
                        <span>{item.total_days || 1} day{(item.total_days || 1) > 1 ? 's' : ''}</span>
                      </div>
                      <div>
                        <NavIcon>
                          <circle cx="12" cy="12" r="9" />
                          <path d="M8 12h8" />
                          <path d="M12 8v8" />
                        </NavIcon>
                        <span>Est. ₱1,000-3,000</span>
                      </div>
                      <div>
                        <NavIcon>
                          <rect x="4" y="5" width="16" height="16" rx="2" />
                          <path d="M8 3v4M16 3v4M4 11h16" />
                        </NavIcon>
                        <span>{item.moderation_status === 'approved' ? 'Flexible date' : 'Apr 6, 2026'}</span>
                      </div>
                    </div>
                    <span className="traveler-inline-link">View Details →</span>
                  </Link>
                ))
              ) : (
                <div className="panel-card panel-card-wide">No itineraries yet. Generate your first itinerary to get personalized recommendations.</div>
              )}
            </div>
          </section>

          <section className="traveler-section">
            <div className="traveler-section-head">
              <h2>Featured Destinations</h2>
              <Link to="/traveler/destinations">Browse all</Link>
            </div>

            <div className="traveler-featured-grid">
              {featuredDestinations.map((item) => (
                <Link className="traveler-feature-card" key={item.id} to={item.id > 0 ? `/traveler/destinations/${item.id}` : '/traveler/destinations'}>
                  <div className="traveler-feature-media">
                    <span>{item.category ? item.category[0].toUpperCase() + item.category.slice(1) : 'Leisure'}</span>
                  </div>
                  <div className="traveler-feature-body">
                    <h3>{item.name}</h3>
                    <p className="traveler-feature-meta">
                      <NavIcon>
                        <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                        <circle cx="12" cy="11" r="2.5" />
                      </NavIcon>
                      {item.province || 'Batangas'}
                    </p>
                    <p className="traveler-feature-copy">{item.short_description || 'Discover scenic views, local culture, and unforgettable day adventures.'}</p>
                    <p className="traveler-feature-foot">
                      <span>★</span>
                      New ({item.reviews_count ?? 0})
                    </p>
                  </div>
                </Link>
              ))}
            </div>
          </section>

          <section className="traveler-community-banner">
            <div>
              <p>Community Spotlight</p>
              <h3>Explore itineraries crafted by fellow travelers</h3>
              <span>Find inspiration and save community plans for your next trip.</span>
            </div>
            <Link to="/traveler/community-itineraries">Explore Community Plans</Link>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
