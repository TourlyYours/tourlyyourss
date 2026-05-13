import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface CommunityItem {
  id: number;
  title: string;
  destination_scope: string;
  total_days: number;
  travel_pace: string | null;
  budget_min: number | null;
  budget_max: number | null;
}

interface CommunityResponse {
  data: CommunityItem[];
  filters: { theme: string; q: string };
  empty_fallback: CommunityItem[];
  theme_options: string[];
}

function Icon({ children }: { children: React.ReactNode }) {
  return <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">{children}</svg>;
}

function titleCase(value: string | null | undefined) {
  if (!value) {
    return 'Balanced';
  }

  return value.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
}

export function TravelerCommunityItinerariesPage() {
  const [items, setItems] = useState<CommunityItem[]>([]);
  const [fallback, setFallback] = useState<CommunityItem[]>([]);
  const [filters, setFilters] = useState({ q: '', theme: 'all' });
  const [themeOptions, setThemeOptions] = useState<string[]>([]);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isRefreshing, setIsRefreshing] = useState(false);
  const hasLoadedOnce = useRef(false);

  const loadList = async (nextFilters = filters) => {
    const response = await api.get<CommunityResponse>('/api/v1/traveler/community-itineraries', { params: nextFilters });
    setItems(response.data.data);
    setFallback(response.data.empty_fallback);
    setThemeOptions(response.data.theme_options);
  };

  useEffect(() => {
    let isActive = true;

    void loadList(filters)
      .catch((caughtError) => {
        if (isActive) {
          setError(normalizeApiError(caughtError));
        }
      })
      .finally(() => {
        if (isActive) {
          setIsLoading(false);
          hasLoadedOnce.current = true;
        }
      });

    return () => {
      isActive = false;
    };
  }, []);

  useEffect(() => {
    if (!hasLoadedOnce.current) {
      return;
    }

    const timeout = window.setTimeout(() => {
      setError(null);
      setIsRefreshing(true);

      void loadList(filters)
        .catch((caughtError) => setError(normalizeApiError(caughtError)))
        .finally(() => setIsRefreshing(false));
    }, filters.q.trim() ? 260 : 80);

    return () => window.clearTimeout(timeout);
  }, [filters]);

  const displayedItems = items.length > 0 ? items : fallback;

  const formatBudget = (item: CommunityItem) => {
    if (!item.budget_min && !item.budget_max) {
      return 'Est. Flexible budget';
    }

    return `Est. ₱${(item.budget_min ?? 0).toLocaleString()}–${(item.budget_max ?? item.budget_min ?? 0).toLocaleString()}`;
  };

  return (
    <DashboardShell eyebrow="Community Plans" title="Community Itineraries">
      <div className="ty-page traveler-community-page">
        <section className="traveler-itineraries-hero traveler-community-hero">
          <div>
            <p className="traveler-itineraries-kicker">Community Library</p>
            <h1>Community Itineraries</h1>
            <p>Browse travel plans shared by fellow CALABARZON travelers and save any itinerary as a reference for your next adventure.</p>
          </div>

          <div className="traveler-community-hero-actions">
            {isRefreshing ? <span className="traveler-community-status">Updating results…</span> : null}
            <Link className="traveler-itineraries-hero-cta" reloadDocument to="/traveler/itineraries/create">
              <Icon>
                <path d="M12 5v14M5 12h14" />
              </Icon>
              Generate New
            </Link>
          </div>
        </section>

        <section className="traveler-community-controls">
          <div className="traveler-community-search">
            <Icon>
              <circle cx="11" cy="11" r="7" />
              <path d="m20 20-3.5-3.5" />
            </Icon>
            <input
              className="ty-input"
              onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))}
              placeholder="Search community itineraries..."
              type="search"
              value={filters.q}
            />
          </div>

          <div className="traveler-community-themes">
            {themeOptions.map((theme) => (
              <button
                className={filters.theme === theme ? 'traveler-community-theme is-active' : 'traveler-community-theme'}
                key={theme}
                onClick={() => setFilters((current) => ({ ...current, theme }))}
                type="button"
              >
                {theme === 'all' ? 'All Themes' : titleCase(theme)}
              </button>
            ))}
          </div>
        </section>

        {error ? <p className="form-error">{error}</p> : null}

        {isLoading ? (
          <section className="traveler-community-layout">
            <div className="traveler-community-grid-wrap">
              <div className="traveler-community-grid">
                {[0, 1, 2, 3].map((i) => (
                  <div className="ty-skeleton" key={i} style={{ height: '180px', borderRadius: '1rem' }} />
                ))}
              </div>
            </div>
            <aside className="traveler-community-sidepanel">
              <div className="ty-skeleton" style={{ height: '180px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '120px', borderRadius: '1rem' }} />
            </aside>
          </section>
        ) : (
          <section className="traveler-community-layout">
            <div className="traveler-community-grid-wrap">
              <p className="traveler-community-count">{displayedItems.length} itineraries found</p>

              <div className="traveler-community-grid">
                {displayedItems.length > 0 ? (
                  displayedItems.map((item) => (
                    <article className="traveler-community-card" key={item.id}>
                      <div className="traveler-community-card-head">
                        <span className="traveler-community-pill">{titleCase(item.travel_pace)}</span>
                        <span className="traveler-community-pill traveler-community-pill-secondary">
                          {items.length > 0 ? 'Shared' : 'Draft'}
                        </span>
                      </div>

                      <h3>{item.title}</h3>

                      <div className="traveler-community-card-meta">
                        <p>
                          <Icon>
                            <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                            <circle cx="12" cy="11" r="2.5" />
                          </Icon>
                          {item.destination_scope || 'CALABARZON'}
                        </p>
                        <p>
                          <Icon>
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                          </Icon>
                          {item.total_days > 0 ? `${item.total_days} days` : 'Flexible'}
                        </p>
                        <p>
                          <Icon>
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v8" />
                            <path d="M9 11h3" />
                          </Icon>
                          {formatBudget(item)}
                        </p>
                      </div>

                      <Link className="traveler-community-link" reloadDocument to={`/traveler/community-itineraries/${item.id}`}>
                        View Details
                        <Icon>
                          <path d="M5 12h14" />
                          <path d="m13 5 7 7-7 7" />
                        </Icon>
                      </Link>
                    </article>
                  ))
                ) : (
                  <div className="ty-empty-state traveler-community-empty">No community itineraries available yet.</div>
                )}
              </div>
            </div>

            <aside className="traveler-community-sidepanel">
              <article className="traveler-community-sidecard traveler-community-sidecard-primary">
                <h2>Build Your Next Route</h2>
                <p>Move from inspiration to planning quickly. Open shared routes, compare ideas, then generate your own itinerary.</p>

                <div className="traveler-community-sideactions">
                  <Link className="ty-btn-primary" reloadDocument to="/traveler/itineraries/create">Generate New Itinerary</Link>
                  <Link className="ty-btn-secondary" reloadDocument to="/traveler/destinations">Browse Destinations</Link>
                </div>
              </article>

              <article className="traveler-community-sidecard traveler-community-sidecard-tips">
                <h3>Quick Tips</h3>
                <ul>
                  <li>Use search to find shared trips by place name.</li>
                  <li>Switch themes to narrow your inspiration quickly.</li>
                  <li>Open details to reuse a plan as your itinerary reference.</li>
                </ul>
              </article>
            </aside>
          </section>
        )}
      </div>
    </DashboardShell>
  );
}
