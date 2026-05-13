import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface Destination {
  id: number;
  name: string;
  category: string | null;
  province: string | null;
  city: string | null;
  short_description: string | null;
  cover_image_url?: string | null;
  approved_reviews_count?: number | string;
  approved_reviews_avg?: number | string | null;
}

interface DestinationListResponse {
  data: Destination[];
  filters: {
    category: string;
    province: string;
    q: string;
  };
  province_options: string[];
}

const CATEGORY_OPTIONS = [
  { value: 'all', label: 'All Categories' },
  { value: 'beach', label: 'Beach' },
  { value: 'mountain', label: 'Mountain' },
  { value: 'adventure', label: 'Adventure' },
  { value: 'leisure', label: 'Leisure' },
  { value: 'culture', label: 'Culture' },
  { value: 'food', label: 'Food' },
];

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function formatCategoryLabel(category: string | null) {
  if (!category) {
    return 'Leisure';
  }

  return category.replace(/\b\w/g, (char) => char.toUpperCase());
}

export function TravelerDestinationsPage() {
  const [items, setItems] = useState<Destination[]>([]);
  const [filters, setFilters] = useState({ q: '', province: 'all', category: 'all' });
  const [provinceOptions, setProvinceOptions] = useState<string[]>([]);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isRefreshing, setIsRefreshing] = useState(false);
  const hasLoadedOnce = useRef(false);

  const loadList = async (nextFilters = filters) => {
    const response = await api.get<DestinationListResponse>('/api/v1/traveler/destinations', {
      params: nextFilters,
    });

    setItems(response.data.data);
    setProvinceOptions(response.data.province_options);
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

  return (
    <DashboardShell eyebrow="Traveler Discovery" title="Explore Destinations">
      <div className="ty-page traveler-destinations-page">
        <section className="traveler-itineraries-hero traveler-destinations-hero">
          <div>
            <p className="traveler-itineraries-kicker">Destination Library</p>
            <h1>Explore Destinations</h1>
            <p>Discover approved destinations across the CALABARZON region.</p>
          </div>

          <div className="traveler-destinations-hero-actions">
            {isRefreshing ? <span className="traveler-destinations-status">Updating results…</span> : null}
            <Link className="traveler-itineraries-hero-cta" reloadDocument to="/traveler/itineraries/create">
              <Icon>
                <path d="M12 5v14M5 12h14" />
              </Icon>
              Generate New
            </Link>
          </div>
        </section>

        <section className="traveler-destinations-controls">
          <div className="traveler-destinations-search">
            <Icon>
              <circle cx="11" cy="11" r="7" />
              <path d="m20 20-3.5-3.5" />
            </Icon>
            <input
              className="ty-input"
              name="q"
              onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))}
              placeholder="Search destinations..."
              type="search"
              value={filters.q}
            />
          </div>

          <div className="traveler-destinations-selects">
            <label className="traveler-destinations-select-wrap">
              <select
                className="ty-input traveler-destinations-select"
                name="province"
                onChange={(event) => setFilters((current) => ({ ...current, province: event.target.value }))}
                value={filters.province}
              >
                <option value="all">All Provinces</option>
                {provinceOptions.map((province) => (
                  <option key={province} value={province}>
                    {province}
                  </option>
                ))}
              </select>
              <Icon>
                <path d="m6 9 6 6 6-6" />
              </Icon>
            </label>

            <label className="traveler-destinations-select-wrap">
              <select
                className="ty-input traveler-destinations-select"
                name="category"
                onChange={(event) => setFilters((current) => ({ ...current, category: event.target.value }))}
                value={filters.category}
              >
                {CATEGORY_OPTIONS.map((category) => (
                  <option key={category.value} value={category.value}>
                    {category.label}
                  </option>
                ))}
              </select>
              <Icon>
                <path d="m6 9 6 6 6-6" />
              </Icon>
            </label>
          </div>
        </section>

        {error ? <p className="form-error">{error}</p> : null}

        {isLoading ? (
          <section className="traveler-destinations-layout">
            <div className="traveler-destinations-grid">
              {[0, 1, 2, 3, 4, 5].map((i) => (
                <div className="ty-skeleton" key={i} style={{ height: '260px', borderRadius: '1rem' }} />
              ))}
            </div>
            <aside className="traveler-destinations-sidepanel">
              <div className="ty-skeleton" style={{ height: '180px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '120px', borderRadius: '1rem' }} />
            </aside>
          </section>
        ) : (
          <section className="traveler-destinations-layout">
            <div className="traveler-destinations-grid">
              {items.length > 0 ? (
                items.map((item) => {
                  const ratingCount = Number(item.approved_reviews_count ?? 0);
                  const ratingAverage = Number(item.approved_reviews_avg ?? 0);
                  const image = item.cover_image_url || '/images/locations/beach.jpg';
                  const province = item.province || 'CALABARZON';
                  const description = item.short_description || `${formatCategoryLabel(item.category)} destination in ${item.city || province}, ${province}.`;

                  return (
                    <Link className="traveler-destination-card" key={item.id} reloadDocument to={`/traveler/destinations/${item.id}`}>
                      <div className="traveler-destination-card-media">
                        <img
                          alt={item.name}
                          onError={(event) => {
                            event.currentTarget.onerror = null;
                            event.currentTarget.src = '/images/locations/beach.jpg';
                          }}
                          src={image}
                        />
                        <span className="traveler-destination-card-chip">{formatCategoryLabel(item.category)}</span>
                      </div>

                      <div className="traveler-destination-card-body">
                        <h3>{item.name}</h3>

                        <p className="traveler-destination-card-location">
                          <Icon>
                            <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                            <circle cx="12" cy="11" r="2.5" />
                          </Icon>
                          {province}
                        </p>

                        <p className="traveler-destination-card-copy">{description}</p>

                        <p className="traveler-destination-card-rating">
                          <span>★</span>
                          {ratingCount > 0 ? `${ratingAverage.toFixed(1)} (${ratingCount})` : 'New (0)'}
                        </p>
                      </div>
                    </Link>
                  );
                })
              ) : (
                <div className="ty-empty-state traveler-destinations-empty">
                  No approved destinations match the current filters.
                </div>
              )}
            </div>

            <aside className="traveler-destinations-sidepanel">
              <article className="traveler-destinations-sidecard traveler-destinations-sidecard-primary">
                <h2>Plan Your Trip</h2>
                <p>Save time by jumping straight to itinerary planning with your selected destinations.</p>

                <div className="traveler-destinations-sideactions">
                  <Link className="ty-btn-primary" reloadDocument to="/traveler/itineraries/create">
                    Generate AI Itinerary
                  </Link>
                  <Link className="ty-btn-secondary" reloadDocument to="/traveler/itineraries">
                    View My Itineraries
                  </Link>
                </div>
              </article>

              <article className="traveler-destinations-sidecard traveler-destinations-sidecard-tips">
                <h3>Quick Tips</h3>
                <ul>
                  <li>Open 2-3 destinations to compare before generating.</li>
                  <li>Mix one major spot with nearby lighter stops.</li>
                  <li>Use short notes in AI Itinerary for better results.</li>
                </ul>
              </article>
            </aside>
          </section>
        )}
      </div>
    </DashboardShell>
  );
}
