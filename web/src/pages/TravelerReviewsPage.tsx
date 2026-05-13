import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface ReviewResponse {
  data: Array<{
    id: number;
    rating: number;
    review: string | null;
    created_at?: string;
    destination?: {
      id: number;
      name: string;
      province: string | null;
      category?: string | null;
    };
  }>;
  summary: {
    review_count: number;
    average_rating: number;
    with_text_count: number;
  };
  meta: {
    total: number;
  };
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function formatReviewDate(date?: string) {
  if (!date) {
    return 'Reviewed recently';
  }

  const parsed = new Date(date);
  if (Number.isNaN(parsed.getTime())) {
    return 'Reviewed recently';
  }

  return `Reviewed ${parsed.toLocaleDateString(undefined, {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  })}`;
}

export function TravelerReviewsPage() {
  const [data, setData] = useState<ReviewResponse | null>(null);
  const [isSelectionMode, setIsSelectionMode] = useState(false);
  const [selectedIds, setSelectedIds] = useState<number[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [isDeleting, setIsDeleting] = useState(false);

  const loadReviews = async () => {
    const response = await api.get<ReviewResponse>('/api/v1/traveler/reviews');
    setData(response.data);
  };

  useEffect(() => {
    void loadReviews()
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setLoading(false));
  }, []);

  const toggleSelected = (reviewId: number) => {
    setSelectedIds((current) => current.includes(reviewId) ? current.filter((id) => id !== reviewId) : [...current, reviewId]);
  };

  const toggleSelectAll = () => {
    const reviewIds = data?.data.map((review) => review.id) ?? [];
    if (reviewIds.length === 0) {
      return;
    }

    setSelectedIds((current) => current.length === reviewIds.length ? [] : reviewIds);
  };

  const enterSelectionMode = () => {
    setStatus(null);
    setIsSelectionMode(true);
  };

  const exitSelectionMode = () => {
    setSelectedIds([]);
    setIsSelectionMode(false);
  };

  const handleDeleteSelected = async () => {
    if (selectedIds.length === 0 || !window.confirm(`Delete ${selectedIds.length} review${selectedIds.length > 1 ? 's' : ''}? This cannot be undone.`)) {
      return;
    }

    setIsDeleting(true);
    setError(null);
    setStatus(null);

    try {
      const response = await api.delete<{ message: string }>('/api/v1/traveler/reviews', {
        data: { ids: selectedIds },
      });
      setStatus(response.data.message);
      const nextSelectedCount = Math.max((data?.data.length ?? 0) - selectedIds.length, 0);
      setSelectedIds([]);
      await loadReviews();
      if (nextSelectedCount === 0) {
        setIsSelectionMode(false);
      }
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsDeleting(false);
    }
  };

  const allSelected = data?.data.length ? selectedIds.length === data.data.length : false;

  return (
    <DashboardShell eyebrow="Traveler Reviews" title="My Reviews">
      {loading ? (
        <div className="ty-page traveler-reviews-page">
          <div className="ty-skeleton" style={{ height: '152px', borderRadius: '1.6rem' }} />
          <div className="ty-skeleton" style={{ height: '96px', borderRadius: '1.3rem' }} />
          <section className="traveler-itineraries-layout">
            <div className="dashboard-stack" style={{ gap: '0.9rem' }}>
              <div className="ty-skeleton" style={{ height: '88px', borderRadius: '1rem' }} />
              {[0, 1, 2].map((i) => (
                <div className="ty-skeleton" key={i} style={{ height: '174px', borderRadius: '1.2rem' }} />
              ))}
            </div>
            <div className="traveler-itineraries-aside">
              <div className="ty-skeleton" style={{ height: '160px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '140px', borderRadius: '1rem' }} />
            </div>
          </section>
        </div>
      ) : (
        <div className="ty-page traveler-reviews-page">
          <section className="traveler-itineraries-hero traveler-reviews-hero">
            <div>
              <p className="traveler-itineraries-kicker">Traveler Feedback</p>
              <h1>My Reviews</h1>
              <p>Manage the destination reviews you have posted, clean up older feedback, and jump back into editing without losing the context of the place you reviewed.</p>
            </div>

            <Link className="traveler-itineraries-hero-cta" reloadDocument to="/traveler/destinations">
              <Icon>
                <path d="M12 5v14M5 12h14" />
              </Icon>
              Review a Destination
            </Link>
          </section>

          <section className="traveler-itineraries-toolbar traveler-reviews-toolbar">
            <div className="traveler-reviews-toolbar-copy">
              <p className="traveler-submission-toolbar-label">Review Actions</p>
              <span>Select reviews to remove them, or open a destination to update the feedback you already posted.</span>
            </div>

            <div className="traveler-reviews-toolbar-actions">
              {isSelectionMode ? (
                <>
                  <label className="traveler-reviews-select-all">
                    <input checked={allSelected} onChange={toggleSelectAll} type="checkbox" />
                    <span>Select all on page</span>
                  </label>
                  <button className="ty-btn-secondary traveler-reviews-cancel-btn" onClick={exitSelectionMode} type="button">
                    Cancel
                  </button>
                  <button
                    className="ty-btn-secondary traveler-reviews-delete-btn"
                    disabled={selectedIds.length === 0 || isDeleting}
                    onClick={() => void handleDeleteSelected()}
                    type="button"
                  >
                    {isDeleting ? 'Deleting…' : selectedIds.length > 0 ? `Delete Selected (${selectedIds.length})` : 'Delete Selected'}
                  </button>
                </>
              ) : (
                <button className="ty-btn-secondary traveler-reviews-mode-btn" onClick={enterSelectionMode} type="button">
                  <Icon>
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                  </Icon>
                  Select
                </button>
              )}
            </div>
          </section>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}

          <section className="traveler-itineraries-layout">
            <div className="dashboard-stack" style={{ gap: '0.9rem' }}>
              <div className="traveler-stat-row traveler-reviews-stat-row">
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value">{data?.summary.review_count ?? 0}</div>
                  <div className="traveler-stat-row-label">Total reviews</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value traveler-reviews-stat-value">{data?.summary.average_rating.toFixed(1) ?? '0.0'}</div>
                  <div className="traveler-stat-row-label">Average rating</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value">{data?.summary.with_text_count ?? 0}</div>
                  <div className="traveler-stat-row-label">Written reviews</div>
                </div>
                <div className="traveler-stat-row-item">
                  <div className="traveler-stat-row-value">{selectedIds.length}</div>
                  <div className="traveler-stat-row-label">Selected</div>
                </div>
              </div>

              <div className="review-list">
                {data && data.data.length > 0 ? data.data.map((review) => {
                  const initial = (review.destination?.name || 'D').slice(0, 1).toUpperCase();
                  const isSelected = selectedIds.includes(review.id);
                  const cardClassName = isSelectionMode
                    ? `review-card traveler-review-card traveler-review-card-selecting${isSelected ? ' traveler-review-card-selected' : ''}`
                    : 'review-card traveler-review-card';

                  return (
                    <article className={cardClassName} key={review.id}>
                      {isSelectionMode ? (
                        <div className="traveler-review-card-check">
                          <input
                            aria-label={`Select review for ${review.destination?.name || 'destination'}`}
                            checked={isSelected}
                            onChange={() => toggleSelected(review.id)}
                            type="checkbox"
                          />
                        </div>
                      ) : null}
                      <div className="review-card-main traveler-review-card-main">
                        <div className="review-destination-initial">{initial}</div>
                        <div className="traveler-review-card-copy">
                          <div className="traveler-review-card-tags">
                            <span className="submission-status-type-pill submission-status-type-pill-destination">Destination review</span>
                            <span className="submission-status-date">{formatReviewDate(review.created_at)}</span>
                          </div>
                          <h3>{review.destination?.name || 'Destination'}</h3>
                          <p className="traveler-review-card-location">{review.destination?.province || 'CALABARZON'}</p>
                          <p className="traveler-review-card-body">{review.review || 'No written feedback added for this rating yet.'}</p>
                          <Link className="traveler-review-card-link" reloadDocument to={`/traveler/destinations/${review.destination?.id}?review=edit`}>
                            Edit Review
                            <Icon>
                              <path d="M5 12h14" />
                              <path d="m13 5 7 7-7 7" />
                            </Icon>
                          </Link>
                        </div>
                      </div>
                      <div className="review-rating traveler-review-rating">
                        <span className="review-rating-value">{review.rating.toFixed(1)}</span>
                        <span className="review-rating-stars">{'★'.repeat(review.rating)}{'☆'.repeat(5 - review.rating)}</span>
                      </div>
                    </article>
                  );
                }) : (
                  <div className="ty-empty-state traveler-reviews-empty">
                    <p className="traveler-reviews-empty-title">No reviews yet.</p>
                    <p>Start reviewing destinations you have visited to help other travelers plan better.</p>
                    <Link className="ty-btn-primary" reloadDocument to="/traveler/destinations">Browse Destinations</Link>
                  </div>
                )}
              </div>
            </div>

            <aside className="traveler-itineraries-aside">
              <article className="traveler-itineraries-sidecard traveler-itineraries-sidecard-primary traveler-reviews-sidecard">
                <h2>Review Tips</h2>
                <p>Helpful reviews make planning easier for everyone. Aim for specific details that help another traveler decide if the stop is worth the trip.</p>
                <ul className="traveler-reviews-tip-list">
                  <li>Share what stood out, not just whether you liked it.</li>
                  <li>Include timing, crowd level, and budget context when useful.</li>
                  <li>Update older reviews when your experience changes.</li>
                </ul>
              </article>

              <article className="traveler-itineraries-sidecard traveler-itineraries-sidecard-tip traveler-reviews-sidecard">
                <h3>What To Do Next</h3>
                <p>Review another destination, or open your itineraries to revisit routes that may deserve updated feedback.</p>
                <div className="traveler-itineraries-side-actions">
                  <Link className="ty-btn-primary" reloadDocument to="/traveler/destinations">Review Another Destination</Link>
                  <Link className="ty-btn-secondary" reloadDocument to="/traveler/itineraries">Open My Itineraries</Link>
                </div>
              </article>
            </aside>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
