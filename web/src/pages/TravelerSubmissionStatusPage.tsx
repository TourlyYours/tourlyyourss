import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface SubmissionResponse {
  items: Array<{
    title: string;
    submitted_at: string;
    status: string;
    message: string | null;
    type: string;
    source_type: string | null;
    source_label: string;
  }>;
  filters: { status: string };
  summary: {
    draft: number;
    pending: number;
    approved: number;
    rejected: number;
  };
}

function formatStatusLabel(status: string) {
  return status[0].toUpperCase() + status.slice(1);
}

function formatTypeLabel(type: string) {
  return type === 'itinerary' ? 'Itinerary' : 'Destination';
}

function formatSubmissionDate(submittedAt: string) {
  const parsed = new Date(submittedAt);

  if (Number.isNaN(parsed.getTime())) {
    return 'Submitted recently';
  }

  return `Submitted ${parsed.toLocaleDateString(undefined, {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  })}`;
}

export function TravelerSubmissionStatusPage() {
  const [data, setData] = useState<SubmissionResponse | null>(null);
  const [statusFilter, setStatusFilter] = useState('all');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const load = async (status = statusFilter) => {
    const response = await api.get<SubmissionResponse>('/api/v1/traveler/submission-status', { params: { status } });
    setData(response.data);
    setStatusFilter(response.data.filters.status);
  };

  useEffect(() => {
    void load()
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setLoading(false));
  }, []);

  const switchFilter = (nextStatus: string) => {
    setStatusFilter(nextStatus);
    setError(null);
    void load(nextStatus).catch((caughtError) => setError(normalizeApiError(caughtError)));
  };

  const FILTERS = [
    { value: 'all', label: 'All Status' },
    { value: 'draft', label: 'Draft' },
    { value: 'pending', label: 'Pending' },
    { value: 'approved', label: 'Approved' },
    { value: 'rejected', label: 'Rejected' },
  ] as const;
  const totalSubmissions = data ? data.summary.draft + data.summary.pending + data.summary.approved + data.summary.rejected : 0;

  return (
    <DashboardShell eyebrow="Submission Tracker" title="Submission Status">
      {loading ? (
        <div className="ty-page traveler-submission-page">
          <div className="ty-skeleton" style={{ height: '152px', borderRadius: '1.6rem' }} />
          <div className="ty-skeleton" style={{ height: '88px', borderRadius: '1.3rem' }} />
          <section className="traveler-itineraries-layout">
            <div className="dashboard-stack" style={{ gap: '0.9rem' }}>
              <div className="ty-skeleton" style={{ height: '88px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '164px', borderRadius: '1.2rem' }} />
              <div className="ty-skeleton" style={{ height: '164px', borderRadius: '1.2rem' }} />
            </div>
            <div className="traveler-itineraries-aside">
              <div className="ty-skeleton" style={{ height: '160px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '130px', borderRadius: '1rem' }} />
            </div>
          </section>
        </div>
      ) : (
        <div className="ty-page traveler-submission-page">
          <section className="traveler-itineraries-hero traveler-submission-hero">
            <div>
              <p className="traveler-itineraries-kicker">Submission Tracker</p>
              <h1>Submission Status</h1>
              <p>Track itinerary drafts, review outcomes, and destination moderation updates in one place without relying on mobile-only submission flows.</p>
            </div>
          </section>

          <section className="traveler-itineraries-toolbar traveler-submission-toolbar">
            <div className="traveler-submission-toolbar-copy">
              <p className="traveler-submission-toolbar-label">Review Status</p>
              <span>Use the filter to separate drafts from moderation results for itineraries and community-submitted destinations.</span>
            </div>

            <label className="traveler-destinations-select-wrap traveler-submission-select-wrap">
              <select
                className="ty-input traveler-destinations-select traveler-submission-select"
                name="status"
                onChange={(event) => switchFilter(event.target.value)}
                value={statusFilter}
              >
                {FILTERS.map((filter) => (
                  <option key={filter.value} value={filter.value}>
                    {filter.label}
                  </option>
                ))}
              </select>
            </label>
          </section>

          {error ? <p className="form-error">{error}</p> : null}

          <section className="traveler-itineraries-layout">
            <div className="dashboard-stack" style={{ gap: '0.9rem' }}>
              <div className="traveler-stat-row submission-status-stat-row">
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value">{totalSubmissions}</div>
                  <div className="traveler-stat-row-label">Total submissions</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value submission-status-stat-value is-draft">{data?.summary.draft ?? 0}</div>
                  <div className="traveler-stat-row-label">Draft</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value submission-status-stat-value is-pending">{data?.summary.pending ?? 0}</div>
                  <div className="traveler-stat-row-label">Pending review</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value submission-status-stat-value is-approved">{data?.summary.approved ?? 0}</div>
                  <div className="traveler-stat-row-label">Approved</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value submission-status-stat-value is-rejected">{data?.summary.rejected ?? 0}</div>
                  <div className="traveler-stat-row-label">Rejected</div>
                </div>
              </div>

              <div className="submission-status-list">
                {data && data.items.length > 0 ? data.items.map((item, index) => (
                  <article className="submission-status-card" key={`${item.type}-${item.title}-${index}`}>
                    <div className="submission-status-card-top">
                      <div className="submission-status-card-copy">
                        <div className="submission-status-card-tags">
                          <span className={`submission-status-type-pill submission-status-type-pill-${item.type}`}>{formatTypeLabel(item.type)}</span>
                          <span className="submission-status-date">{formatSubmissionDate(item.submitted_at)}</span>
                        </div>
                        <h3>{item.title}</h3>
                        <p>{item.source_label}</p>
                      </div>
                      <span className={`status-badge ${item.status}`}>{formatStatusLabel(item.status)}</span>
                    </div>
                    {item.message ? <p className="submission-status-message">{item.message}</p> : null}
                  </article>
                )) : <div className="ty-empty-state traveler-itineraries-empty">No submissions match this status yet.</div>}
              </div>
            </div>

            <aside className="traveler-itineraries-aside">
              <article className="traveler-itineraries-sidecard traveler-itineraries-sidecard-tip submission-status-sidecard">
                <h3>What To Do Next</h3>
                <p>Keep your queue moving by creating another itinerary draft or browsing destinations that can inform your next shared route.</p>
                <div className="traveler-itineraries-side-actions">
                  <Link className="ty-btn-primary" reloadDocument to="/traveler/itineraries/create">Generate New Itinerary</Link>
                  <Link className="ty-btn-secondary" reloadDocument to="/traveler/destinations">Browse Destinations</Link>
                </div>
              </article>
            </aside>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
