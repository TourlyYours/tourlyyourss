import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface ItinerarySummary {
  id: number;
  title: string;
  destination_scope: string | null;
  travel_pace: string | null;
  source_type: string;
  total_days: number;
  budget_min: number | null;
  budget_max: number | null;
  trip_start_date: string | null;
}

interface ListResponse {
  data: ItinerarySummary[];
  filters: {
    q: string;
    status: string;
  };
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function formatBudget(item: ItinerarySummary) {
  if (!item.budget_min && !item.budget_max) {
    return 'Est. Flexible budget';
  }

  return `Est. ₱${(item.budget_min ?? 0).toLocaleString()}–${(item.budget_max ?? item.budget_min ?? 0).toLocaleString()}`;
}

function formatSourceLabel(sourceType: string) {
  return sourceType === 'ai_generated' ? 'Generated' : 'Saved';
}

function formatPaceLabel(pace: string | null) {
  return (pace || 'balanced').replace(/\b\w/g, (char) => char.toUpperCase());
}

export function TravelerItinerariesPage() {
  const [items, setItems] = useState<ItinerarySummary[]>([]);
  const [filters, setFilters] = useState({ q: '', status: 'all' });
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  const loadList = async (nextFilters = filters) => {
    const response = await api.get<ListResponse>('/api/v1/traveler/itineraries', {
      params: nextFilters,
    });
    setItems(response.data.data);
    setFilters(response.data.filters);
  };

  useEffect(() => {
    void loadList()
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  }, []);

  const applyFilters = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setError(null);

    try {
      await loadList(filters);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  return (
    <DashboardShell eyebrow="Traveler Planner" title="My Itineraries">
      <div className="traveler-itineraries-page">
        <section className="traveler-itineraries-hero">
          <div>
            <p className="traveler-itineraries-kicker">Trip Library</p>
            <h1>My itineraries</h1>
            <p>Review your saved and AI-generated plans, reopen past routes, and start a new itinerary when you need a fresh direction.</p>
          </div>
          <Link className="traveler-itineraries-hero-cta" reloadDocument to="/traveler/itineraries/create">
            <Icon>
              <path d="M12 5v14M5 12h14" />
            </Icon>
            Generate New
          </Link>
        </section>

        <section className="traveler-itineraries-toolbar">
          <form className="traveler-itineraries-filterbar" onSubmit={applyFilters}>
            <div className="traveler-itineraries-search">
              <Icon>
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-3.5-3.5" />
              </Icon>
              <input
                className="ty-input"
                name="q"
                onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))}
                placeholder="Search itineraries..."
                type="search"
                value={filters.q}
              />
            </div>

            <select
              className="ty-input traveler-itineraries-select"
              name="status"
              onChange={(event) => setFilters((current) => ({ ...current, status: event.target.value }))}
              value={filters.status}
            >
              <option value="all">All Status</option>
              <option value="saved">Saved</option>
              <option value="generated">Generated</option>
            </select>
          </form>
        </section>

        {error ? <p className="form-error">{error}</p> : null}

        {isLoading ? (
          <section className="traveler-itineraries-layout">
            <div className="traveler-itineraries-grid">
              {[0, 1, 2, 3].map((i) => (
                <div className="ty-skeleton" key={i} style={{ height: '180px', borderRadius: '1rem' }} />
              ))}
            </div>
            <aside className="traveler-itineraries-aside">
              <div className="ty-skeleton" style={{ height: '180px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '120px', borderRadius: '1rem' }} />
            </aside>
          </section>
        ) : (
          <section className="traveler-itineraries-layout">
            <div className="traveler-itineraries-grid">
              {items.length > 0 ? (
                items.map((item) => (
                  <article className="traveler-itinerary-card" key={item.id}>
                    <div className="traveler-itinerary-card-head">
                      <span className="traveler-itinerary-pill">{formatPaceLabel(item.travel_pace)}</span>
                      <span className="traveler-itinerary-pill traveler-itinerary-pill-secondary">{formatSourceLabel(item.source_type)}</span>
                    </div>

                    <h3>{item.title}</h3>

                    <div className="traveler-itinerary-meta">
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
                        {item.total_days} day{item.total_days > 1 ? 's' : ''}
                      </p>
                      <p>
                        <Icon>
                          <circle cx="12" cy="12" r="9" />
                          <path d="M14.5 9a2.5 2.5 0 0 0-5 0c0 3.5 5 2 5 5a2.5 2.5 0 0 1-5 0" />
                          <path d="M12 7v10" />
                        </Icon>
                        {formatBudget(item)}
                      </p>
                      <p>
                        <Icon>
                          <path d="M8 2v4M16 2v4" />
                          <rect x="3" y="6" width="18" height="15" rx="2" />
                        </Icon>
                        {item.trip_start_date ? new Date(item.trip_start_date).toLocaleDateString() : 'Flexible date'}
                      </p>
                    </div>

                    <Link className="traveler-itinerary-link" reloadDocument to={`/traveler/itineraries/${item.id}`}>
                      View Details
                      <Icon>
                        <path d="M5 12h14" />
                        <path d="m13 5 7 7-7 7" />
                      </Icon>
                    </Link>
                  </article>
                ))
              ) : (
                <div className="ty-empty-state traveler-itineraries-empty">
                  No itineraries found. Create your first plan with the AI itinerary generator.
                </div>
              )}
            </div>

            <aside className="traveler-itineraries-aside">
              <article className="traveler-itineraries-sidecard traveler-itineraries-sidecard-primary">
                <h2>Build your next route</h2>
                <p>Move from inspiration to planning fast. Open older plans, tune trip details, or generate a completely new route.</p>

                <div className="traveler-itineraries-side-actions">
                  <Link className="ty-btn-primary" reloadDocument to="/traveler/itineraries/create">
                    Generate New Itinerary
                  </Link>
                  <Link className="ty-btn-secondary" reloadDocument to="/traveler/destinations">
                    Browse Destinations
                  </Link>
                </div>
              </article>

              <article className="traveler-itineraries-sidecard traveler-itineraries-sidecard-tip">
                <h3>Quick Tips</h3>
                <ul>
                  <li>Use search to find trips by place name.</li>
                  <li>Switch status to separate saved and generated routes.</li>
                  <li>Open details to edit dates, budget, and route breakdown.</li>
                </ul>
              </article>
            </aside>
          </section>
        )}
      </div>
    </DashboardShell>
  );
}
