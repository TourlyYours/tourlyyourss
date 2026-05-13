import { useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface PackageDetail {
  id: number;
  title: string;
  package_type: string | null;
  price_from: number | null;
  price_to: number | null;
  visibility_status: string;
  duration_days: number | null;
  description: string | null;
  destination_coverage: string[];
  feature_tags: string[];
  contact_link: string | null;
  history_entries: Array<{
    id: number;
    event_type: string;
    created_at: string;
    actor?: {
      name?: string;
    };
  }>;
}

const emptyForm = {
  title: '',
  description: '',
  package_type: '',
  price_from: '',
  price_to: '',
  duration_days: '',
  destination_coverage: '',
  feature_tags: '',
  contact_link: '',
  visibility_status: 'draft',
};

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function splitValues(value: string) {
  return value
    .split(',')
    .map((item) => item.trim())
    .filter(Boolean);
}

function formatCurrencyRange(priceFrom: string, priceTo: string) {
  const min = priceFrom ? Number(priceFrom) : 0;
  const max = priceTo ? Number(priceTo) : 0;

  if (min && max) {
    return `₱${min.toLocaleString()} to ₱${max.toLocaleString()}`;
  }

  if (min) {
    return `From ₱${min.toLocaleString()}`;
  }

  if (max) {
    return `Up to ₱${max.toLocaleString()}`;
  }

  return 'Set package pricing';
}

function humanizeStatus(value: string) {
  if (value === 'published') return 'Published';
  if (value === 'draft') return 'Draft';
  return value.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
}

export function AgencyPackageFormPage() {
  const { packageId } = useParams();
  const navigate = useNavigate();
  const [form, setForm] = useState(emptyForm);
  const [historyEntries, setHistoryEntries] = useState<PackageDetail['history_entries']>([]);
  const [error, setError] = useState<string | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(Boolean(packageId));
  const [isSaving, setIsSaving] = useState(false);
  const [activePreviewDay, setActivePreviewDay] = useState(1);
  const isEditing = Boolean(packageId);

  useEffect(() => {
    if (!packageId) {
      return;
    }

    void api
      .get<{ package: PackageDetail }>(`/api/v1/agency/packages/${packageId}`)
      .then((response) => {
        const current = response.data.package;
        setHistoryEntries(current.history_entries);
        setForm({
          title: current.title,
          description: current.description || '',
          package_type: current.package_type || '',
          price_from: current.price_from?.toString() || '',
          price_to: current.price_to?.toString() || '',
          duration_days: current.duration_days?.toString() || '',
          destination_coverage: current.destination_coverage.join(', '),
          feature_tags: current.feature_tags.join(', '),
          contact_link: current.contact_link || '',
          visibility_status: current.visibility_status || 'draft',
        });
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  }, [packageId]);

  const destinationCoverage = useMemo(() => splitValues(form.destination_coverage), [form.destination_coverage]);
  const featureTags = useMemo(() => splitValues(form.feature_tags), [form.feature_tags]);
  const durationDays = Math.max(1, Number(form.duration_days) || 1);
  const packageTitle = form.title.trim() || (isEditing ? 'Edit Package' : 'Create Package');
  const packageType = form.package_type.trim() || 'Custom package';
  const packagePricing = formatCurrencyRange(form.price_from, form.price_to);
  const primaryDestination = destinationCoverage[0] || 'CALABARZON';
  const previewTitle =
    destinationCoverage[activePreviewDay - 1] ||
    destinationCoverage[(activePreviewDay - 1) % Math.max(destinationCoverage.length, 1)] ||
    packageTitle;
  const previewTag = featureTags[activePreviewDay - 1] || featureTags[0] || packageType;
  const previewNote =
    form.description.trim() ||
    'Use this editable package profile to shape how travelers understand the route, coverage, and experience highlights.';

  useEffect(() => {
    setActivePreviewDay((current) => Math.min(current, durationDays));
  }, [durationDays]);

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const payload = {
        ...form,
        price_from: form.price_from ? Number(form.price_from) : null,
        price_to: form.price_to ? Number(form.price_to) : null,
        duration_days: form.duration_days ? Number(form.duration_days) : null,
      };

      if (packageId) {
        await api.put(`/api/v1/agency/packages/${packageId}`, payload);
        setStatus('Package saved successfully.');
      } else {
        const response = await api.post<{ package: PackageDetail }>('/api/v1/agency/packages', payload);
        setStatus('Package saved successfully.');
        navigate(`/agency/packages/${response.data.package.id}/edit`, { replace: true });
      }
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <DashboardShell eyebrow="Agency Inventory" title={isEditing ? 'Edit Package' : 'Create Package'}>
      <div className="ty-page agency-package-editor-page">
        {isLoading ? (
          error ? (
            <section className="ty-card">{error}</section>
          ) : (
            <>
              <div className="ty-skeleton" style={{ height: '104px', borderRadius: '1.4rem' }} />
              <div className="two-column-feature" style={{ alignItems: 'start' }}>
                <div style={{ display: 'grid', gap: '0.75rem' }}>
                  <div className="ty-skeleton" style={{ height: '44px', borderRadius: '0.8rem' }} />
                  <div className="ty-skeleton" style={{ height: '280px', borderRadius: '1rem' }} />
                  <div className="ty-skeleton" style={{ height: '520px', borderRadius: '1rem' }} />
                </div>
                <div style={{ display: 'grid', gap: '0.875rem' }}>
                  <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1rem' }} />
                  <div className="ty-skeleton" style={{ height: '240px', borderRadius: '1rem' }} />
                </div>
              </div>
            </>
          )
        ) : (
          <>
            <section className="traveler-itinerary-detail-header agency-package-detail-header">
              <div className="traveler-itinerary-detail-heading">
                <div className="traveler-itinerary-detail-title-row">
                  <Link className="traveler-itinerary-detail-back" to="/agency/packages">
                    <Icon>
                      <path d="M15 18 9 12l6-6" />
                    </Icon>
                  </Link>
                  <h1 className="traveler-itinerary-detail-title">{packageTitle}</h1>
                </div>

                <div className="traveler-itinerary-detail-meta">
                  <span className="traveler-itinerary-detail-meta-item">
                    <Icon>
                      <path d="M4 7h16M4 12h10M4 17h7" />
                      <rect x="3" y="4" width="18" height="16" rx="2" />
                    </Icon>
                    {packageType}
                  </span>
                  <span className="traveler-itinerary-detail-meta-item">
                    <Icon>
                      <circle cx="12" cy="12" r="9" />
                      <path d="M12 7v5l3 2" />
                    </Icon>
                    {durationDays} day{durationDays > 1 ? 's' : ''}
                  </span>
                  <span className="traveler-itinerary-detail-meta-item">
                    <Icon>
                      <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                      <circle cx="12" cy="11" r="2.5" />
                    </Icon>
                    {primaryDestination}
                  </span>
                </div>
              </div>

              <div className="traveler-itinerary-detail-actions">
                <Link className="traveler-itinerary-detail-action traveler-itinerary-detail-action-secondary" to="/agency/packages">
                  Back to Packages
                </Link>
                <button
                  className="traveler-itinerary-detail-action traveler-itinerary-detail-action-primary"
                  disabled={isSaving}
                  form="agency-package-form"
                  type="submit"
                >
                  {isSaving ? 'Saving...' : 'Save Package'}
                </button>
              </div>
            </section>

            <form className="two-column-feature agency-package-editor-layout" id="agency-package-form" onSubmit={handleSubmit}>
              <div className="traveler-itinerary-detail-main agency-package-editor-main">
                <section className="traveler-itinerary-source-banner agency-package-editor-banner">
                  This package preview helps you shape the <strong>traveler-facing story</strong> for the route,
                  coverage, pricing expectations, and the recommendation signals used across TourlyYours.
                </section>

                <div className="traveler-day-tabs agency-package-day-tabs">
                  {Array.from({ length: durationDays }, (_, index) => {
                    const dayNumber = index + 1;

                    return (
                      <button
                        className={`traveler-day-tab${activePreviewDay === dayNumber ? ' is-active' : ''}`}
                        key={dayNumber}
                        onClick={() => setActivePreviewDay(dayNumber)}
                        type="button"
                      >
                        Day {dayNumber}
                      </button>
                    );
                  })}
                </div>

                <article className="traveler-day-card agency-package-preview-card">
                  <div className="agency-package-preview-head">
                    <div>
                      <p className="agency-package-preview-eyebrow">Traveler Preview</p>
                      <h2 className="traveler-day-card-title">
                        Day {activePreviewDay}: {previewTitle}
                      </h2>
                    </div>
                    <span className="traveler-stop-badge type-default">Editable Listing Preview</span>
                  </div>

                  <div className="traveler-day-stops">
                    <div className="traveler-stop-block">
                      <p className="traveler-stop-time">08:00 AM</p>
                      <article className="traveler-stop-item">
                        <div className="traveler-stop-header">
                          <h3 className="traveler-stop-title">{previewTitle}</h3>
                          <span className="traveler-stop-badge type-default">{packageType}</span>
                        </div>
                        <p className="traveler-stop-location">
                          {destinationCoverage.join(', ') || 'Add destination coverage to define the route'}
                        </p>
                        <p className="traveler-stop-notes">{previewNote}</p>
                      </article>
                    </div>

                    <div className="traveler-stop-block">
                      <p className="traveler-stop-time">01:00 PM</p>
                      <article className="traveler-stop-item">
                        <div className="traveler-stop-header">
                          <h3 className="traveler-stop-title">{previewTag}</h3>
                          <span className="traveler-stop-badge type-default">Feature Focus</span>
                        </div>
                        <p className="traveler-stop-location">{packagePricing}</p>
                        <p className="traveler-stop-notes">
                          Refine your feature tags and description so this package is easier to match to traveler preferences.
                        </p>
                      </article>
                    </div>
                  </div>
                </article>

                <article className="ty-card agency-package-edit-card">
                  <div className="agency-package-edit-card-head">
                    <div>
                      <p className="agency-package-preview-eyebrow">Editable Details</p>
                      <h2 className="agency-form-title">Package Basics</h2>
                    </div>
                  </div>

                  <div className="agency-package-form-grid">
                    <label>
                      <span>Package title</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, title: event.target.value }))} required value={form.title} />
                    </label>
                    <label>
                      <span>Package type</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, package_type: event.target.value }))} value={form.package_type} />
                    </label>
                    <label>
                      <span>Duration (days)</span>
                      <input className="ty-input" min="1" onChange={(event) => setForm((current) => ({ ...current, duration_days: event.target.value }))} type="number" value={form.duration_days} />
                    </label>
                    <label>
                      <span>Visibility</span>
                      <select className="ty-input" onChange={(event) => setForm((current) => ({ ...current, visibility_status: event.target.value }))} value={form.visibility_status}>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                      </select>
                    </label>
                  </div>
                </article>

                <article className="ty-card agency-package-edit-card">
                  <div className="agency-package-edit-card-head">
                    <div>
                      <p className="agency-package-preview-eyebrow">Traveler-Facing Details</p>
                      <h2 className="agency-form-title">Pricing and Description</h2>
                    </div>
                  </div>

                  <div className="agency-package-form-grid">
                    <label>
                      <span>Price from</span>
                      <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, price_from: event.target.value }))} type="number" value={form.price_from} />
                    </label>
                    <label>
                      <span>Price to</span>
                      <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, price_to: event.target.value }))} type="number" value={form.price_to} />
                    </label>
                    <label className="agency-profile-wide">
                      <span>Description</span>
                      <textarea className="ty-input" onChange={(event) => setForm((current) => ({ ...current, description: event.target.value }))} rows={5} value={form.description} />
                    </label>
                  </div>
                </article>

                <article className="ty-card agency-package-edit-card">
                  <div className="agency-package-edit-card-head">
                    <div>
                      <p className="agency-package-preview-eyebrow">Matching Signals</p>
                      <h2 className="agency-form-title">Coverage and Matching Tags</h2>
                    </div>
                  </div>

                  <div className="agency-package-form-grid">
                    <label className="agency-profile-wide">
                      <span>Destination coverage</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, destination_coverage: event.target.value }))} value={form.destination_coverage} />
                      <small>Comma-separated, for example: Batangas, Tagaytay, Rizal.</small>
                    </label>
                    <label className="agency-profile-wide">
                      <span>Feature tags</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, feature_tags: event.target.value }))} value={form.feature_tags} />
                      <small>Comma-separated tags used for recommendation matching.</small>
                    </label>
                    <label className="agency-profile-wide">
                      <span>Verified contact link</span>
                      <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, contact_link: event.target.value }))} value={form.contact_link} />
                    </label>
                  </div>
                </article>

                {status ? <p className="form-success">{status}</p> : null}
                {error ? <p className="form-error">{error}</p> : null}
              </div>

              <aside className="traveler-itinerary-aside agency-package-editor-aside">
                <article className="traveler-budget-card agency-package-summary-card">
                  <h3>Package Summary</h3>
                  <p className="traveler-budget-total">{packagePricing.replace(' to ', ' - ')}</p>
                  <p className="traveler-budget-subtitle">
                    {humanizeStatus(form.visibility_status)} listing · {durationDays} day{durationDays > 1 ? 's' : ''}
                  </p>

                  <div className="traveler-budget-lines">
                    <div className="traveler-budget-line">
                      <span className="traveler-budget-line-label">Primary destination</span>
                      <span className="traveler-budget-line-value">{primaryDestination}</span>
                    </div>
                    <div className="traveler-budget-line">
                      <span className="traveler-budget-line-label">Package type</span>
                      <span className="traveler-budget-line-value">{packageType}</span>
                    </div>
                    <div className="traveler-budget-line">
                      <span className="traveler-budget-line-label">Coverage points</span>
                      <span className="traveler-budget-line-value">{destinationCoverage.length || 0}</span>
                    </div>
                    <div className="traveler-budget-line">
                      <span className="traveler-budget-line-label">Feature tags</span>
                      <span className="traveler-budget-line-value">{featureTags.length || 0}</span>
                    </div>
                  </div>
                </article>

                <div className="traveler-agency-recs agency-package-sidebar-card">
                  <div className="traveler-agency-recs-heading">
                    <h3>Publishing Notes</h3>
                    <p>Stronger titles, clear coverage, and focused tags improve how the package is matched to traveler preferences.</p>
                  </div>

                  <article className="agency-history-row agency-package-note-row">
                    <div>
                      <p className="agency-history-event">Contact link</p>
                      <p className="agency-history-meta">
                        {form.contact_link.trim() || 'Add a verified booking or inquiry link for traveler referrals.'}
                      </p>
                    </div>
                  </article>

                  {historyEntries.length > 0 ? (
                    <div className="agency-package-history-block">
                      <div className="traveler-agency-recs-heading">
                        <h3>Package History</h3>
                        <p>Recent updates to this listing.</p>
                      </div>
                      <div className="agency-history-list">
                        {historyEntries.map((entry) => (
                          <div className="agency-history-row" key={entry.id}>
                            <div>
                              <p className="agency-history-event">{entry.event_type}</p>
                              <p className="agency-history-meta">{entry.actor?.name || 'System'}</p>
                            </div>
                            <span className="agency-history-time">{new Date(entry.created_at).toLocaleString()}</span>
                          </div>
                        ))}
                      </div>
                    </div>
                  ) : null}
                </div>
              </aside>
            </form>
          </>
        )}
      </div>
    </DashboardShell>
  );
}
