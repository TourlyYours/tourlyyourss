import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface PackageSummary {
  id: number;
  title: string;
  package_type: string | null;
  price_from: number | null;
  visibility_status: string;
  duration_days?: number | null;
}

interface PackagesResponse {
  data: PackageSummary[];
  agency_state: {
    verification_status: string;
    has_submission: boolean;
  };
}

export function AgencyPackagesPage() {
  const [items, setItems] = useState<PackageSummary[]>([]);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    void api
      .get<PackagesResponse>('/api/v1/agency/packages')
      .then((response) => setItems(response.data.data))
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  }, []);

  return (
    <DashboardShell eyebrow="Agency Inventory" title="Tour Packages">
      <div className="ty-page agency-dashboard-page">
        {isLoading ? (
          error ? (
            <section className="ty-card">{error}</section>
          ) : (
            <>
              <div className="ty-skeleton" style={{ height: '152px', borderRadius: '1.6rem' }} />
              <section className="agency-package-grid">
                {[0, 1, 2].map((i) => (
                  <div className="ty-skeleton" key={i} style={{ height: '280px', borderRadius: '1.3rem' }} />
                ))}
              </section>
            </>
          )
        ) : (
          <>
            <section className="traveler-itineraries-hero agency-dashboard-hero agency-packages-hero">
              <div className="agency-packages-hero-copy">
                <p className="traveler-itineraries-kicker">Agency Inventory</p>
                <h1>Tour Packages</h1>
                <p>Manage the offerings travelers can discover, keep availability visible, and update package details used for recommendation matching.</p>
              </div>

              <div className="agency-packages-hero-actions">
                <Link className="traveler-itineraries-hero-cta" to="/agency/packages/create">
                  + Add Package
                </Link>
              </div>
            </section>

            <section className="agency-package-grid">
              {items.length > 0 ? (
                items.map((item) => {
                  const active = item.visibility_status === 'published';
                  return (
                    <article className="agency-package-card" key={item.id}>
                      <div className="agency-package-media">
                        <span className={active ? 'agency-package-badge is-active' : 'agency-package-badge is-draft'}>
                          {active ? 'Active' : 'Draft'}
                        </span>
                      </div>
                      <div className="agency-package-body">
                        <div className="agency-package-head">
                          <div>
                            <h3>{item.title}</h3>
                            <p>
                              {item.duration_days || 1} day{(item.duration_days || 1) > 1 ? 's' : ''} · ₱
                              {(item.price_from ?? 0).toLocaleString()}/person
                            </p>
                          </div>
                          <Link className="ty-btn-secondary agency-package-menu" to={`/agency/packages/${item.id}/edit`}>
                            ⋮
                          </Link>
                        </div>
                      </div>
                    </article>
                  );
                })
              ) : (
                error ? <div className="ty-empty-state">{error}</div> : <div className="ty-empty-state">No tour packages yet.</div>
              )}
            </section>
          </>
        )}
      </div>
    </DashboardShell>
  );
}
