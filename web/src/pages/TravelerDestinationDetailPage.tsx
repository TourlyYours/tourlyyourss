import { useEffect, useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface Destination {
  id: number;
  name: string;
  category: string | null;
  province: string | null;
  city: string | null;
  short_description: string | null;
  description: string | null;
  tags?: string[];
  open_hours?: Record<string, string>;
  estimated_cost_min?: number | null;
  estimated_cost_max?: number | null;
  cover_image_url?: string | null;
}

interface DestinationReview {
  id: number;
  rating: number;
  review: string | null;
  created_at: string;
  user?: {
    name: string;
  };
}

interface DestinationDetailResponse {
  destination: Destination;
  reviews: DestinationReview[];
  review_summary: {
    average_rating: number;
    review_count: number;
    rating_breakdown: Record<string, { count: number; percent: number }>;
  };
  existing_review: DestinationReview | null;
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function titleCase(value: string | null | undefined) {
  if (!value) {
    return '';
  }

  return value.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
}

export function TravelerDestinationDetailPage() {
  const { destinationId } = useParams();
  const location = useLocation();
  const [data, setData] = useState<DestinationDetailResponse | null>(null);
  const [rating, setRating] = useState('5');
  const [review, setReview] = useState('');
  const [hoverRating, setHoverRating] = useState(0);
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);
  const [isReviewOpen, setIsReviewOpen] = useState(false);
  const [heroImageSrc, setHeroImageSrc] = useState('/images/locations/beach.jpg');

  const loadDetail = async () => {
    const response = await api.get<DestinationDetailResponse>(`/api/v1/traveler/destinations/${destinationId}`);
    setData(response.data);
    setRating(String(response.data.existing_review?.rating ?? 5));
    setReview(response.data.existing_review?.review ?? '');
  };

  useEffect(() => {
    void loadDetail().catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [destinationId]);

  useEffect(() => {
    const candidate = data?.destination.cover_image_url?.trim() || '/images/locations/beach.jpg';
    const image = new Image();

    image.onload = () => setHeroImageSrc(candidate);
    image.onerror = () => setHeroImageSrc('/images/locations/beach.jpg');
    image.src = candidate;
  }, [data?.destination.cover_image_url]);

  useEffect(() => {
    if (!data?.existing_review) {
      return;
    }

    const params = new URLSearchParams(location.search);
    if (params.get('review') === 'edit') {
      setIsReviewOpen(true);
    }
  }, [data?.existing_review, location.search]);

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (!data) {
      return;
    }

    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const response = await api.post<{ message: string }>(`/api/v1/traveler/destinations/${data.destination.id}/reviews`, {
        rating: Number(rating),
        review,
      });
      setStatus(response.data.message);
      setIsReviewOpen(false);
      await loadDetail();
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  if (!data && !error) {
    return (
      <DashboardShell eyebrow="Traveler Discovery" title="Destination Details">
        <div className="ty-page">
          <div className="ty-card">Loading destination…</div>
        </div>
      </DashboardShell>
    );
  }

  const destination = data?.destination;
  const reviews = data?.reviews ?? [];
  const summary = data?.review_summary;
  const tags = (destination?.tags || []).filter(Boolean).slice(0, 5);
  const openHours = destination?.open_hours?.display || destination?.open_hours?.daily || 'Check local advisory';
  const costText = destination && (destination.estimated_cost_min || destination.estimated_cost_max)
    ? `Php ${(destination.estimated_cost_min ?? 0).toLocaleString()} - ${(destination.estimated_cost_max ?? destination.estimated_cost_min ?? 0).toLocaleString()}`
    : 'Varies by activity';
  const bestTime = ['beach', 'adventure', 'mountain', 'nature'].includes((destination?.category || '').toLowerCase())
    ? 'November to May (dry season)'
    : 'Year-round (weekday mornings recommended)';
  const averageRating = summary?.average_rating && summary.average_rating > 0 ? summary.average_rating.toFixed(1) : '4.8';
  const reviewCount = summary?.review_count ?? 0;

  return (
    <DashboardShell eyebrow="Traveler Discovery" title={destination?.name || 'Destination Details'}>
      <div className="ty-page traveler-destination-detail-page">
        <section className="traveler-destination-detail-head">
          <Link className="traveler-destination-detail-back" reloadDocument to="/traveler/destinations">
            <Icon>
              <path d="m15 18-6-6 6-6" />
            </Icon>
            Back
          </Link>
          <h1>{destination?.name}</h1>
          <p className="traveler-destination-detail-place">
            <Icon>
              <path d="M12 21s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" />
              <circle cx="12" cy="10" r="2.5" />
            </Icon>
            {destination?.city || 'CALABARZON'}, {destination?.province || 'CALABARZON'}
          </p>
        </section>

        <section className="traveler-destination-detail-hero">
          <div
            aria-label={destination?.name}
            className="traveler-destination-detail-hero-media"
            role="img"
            style={{
              backgroundImage: `linear-gradient(180deg, rgba(15, 23, 42, 0.04), rgba(15, 23, 42, 0.16)), url('${heroImageSrc}')`,
            }}
          />

          <div className="traveler-destination-detail-hero-overlay">
            <div className="traveler-destination-detail-tags">
              {(tags.length > 0 ? tags : [destination?.category || 'Destination']).map((tag) => (
                <span key={tag}>{titleCase(tag)}</span>
              ))}
            </div>

            <div className="traveler-destination-detail-score">
              <span className="traveler-destination-detail-score-star">★</span>
              <strong>{averageRating}</strong>
              <span>({reviewCount})</span>
            </div>
          </div>
        </section>

        <section className="traveler-destination-detail-layout">
          <div className="traveler-destination-detail-main">
            <article className="ty-card traveler-destination-detail-card">
              <h2>About this Destination</h2>
              <p className="traveler-destination-detail-description">
                {destination?.description || destination?.short_description || 'No destination summary available yet.'}
              </p>

              <div className="traveler-destination-detail-facts">
                <div>
                  <p className="traveler-destination-detail-fact-label">
                    <Icon>
                      <circle cx="12" cy="12" r="9" />
                      <path d="M12 7v5l3 2" />
                    </Icon>
                    Operating Hours
                  </p>
                  <strong>{openHours}</strong>
                </div>
                <div>
                  <p className="traveler-destination-detail-fact-label">
                    <Icon>
                      <path d="M8 2v4M16 2v4" />
                      <rect x="3" y="6" width="18" height="15" rx="2" />
                    </Icon>
                    Best Time to Visit
                  </p>
                  <strong>{bestTime}</strong>
                </div>
                <div className="traveler-destination-detail-facts-wide">
                  <p className="traveler-destination-detail-fact-label">
                    <Icon>
                      <path d="M4 7h16" />
                      <rect x="3" y="5" width="18" height="14" rx="2" />
                      <circle cx="12" cy="12" r="2.5" />
                    </Icon>
                    Entrance / Activity Fee
                  </p>
                  <strong>{costText}</strong>
                </div>
              </div>
            </article>

            <article className="ty-card traveler-destination-detail-card">
              <div className="traveler-destination-detail-section-head">
                <h3>Traveler Reviews</h3>
                <button
                  className="traveler-destination-review-toggle"
                  onClick={() => setIsReviewOpen((current) => !current)}
                  type="button"
                >
                  <Icon>
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                  </Icon>
                  {data?.existing_review ? 'Edit Your Review' : 'Write a Review'}
                </button>
              </div>

              {isReviewOpen ? (
                <form className="traveler-destination-review-form" onSubmit={handleSubmit}>
                  <p className="traveler-destination-review-title">{data?.existing_review ? 'Update Your Experience' : 'Share Your Experience'}</p>

                  <label className="traveler-destination-review-field">
                    <span>Your Rating</span>
                    <div className="traveler-destination-review-stars-picker">
                      {[1, 2, 3, 4, 5].map((value) => {
                        const active = (hoverRating || Number(rating)) >= value;
                        return (
                          <button
                            aria-label={`Rate ${value} star${value > 1 ? 's' : ''}`}
                            className={active ? 'is-active' : ''}
                            key={value}
                            onClick={() => setRating(String(value))}
                            onMouseEnter={() => setHoverRating(value)}
                            onMouseLeave={() => setHoverRating(0)}
                            type="button"
                          >
                            ★
                          </button>
                        );
                      })}
                    </div>
                  </label>

                  <label className="traveler-destination-review-field">
                    <span>Your Review</span>
                    <textarea className="ty-input" onChange={(event) => setReview(event.target.value)} placeholder="Share what you experienced at this destination..." rows={4} value={review} />
                  </label>

                  {status ? <p className="form-success">{status}</p> : null}
                  {error ? <p className="form-error">{error}</p> : null}

                  <div className="traveler-destination-review-actions">
                    <button className="traveler-destination-review-cancel" onClick={() => setIsReviewOpen(false)} type="button">
                      Cancel
                    </button>
                    <button className="ty-btn-primary" disabled={isSaving} type="submit">
                      {isSaving ? 'Saving…' : data?.existing_review ? 'Save Changes' : 'Submit Review'}
                    </button>
                  </div>
                </form>
              ) : null}

              <div className="traveler-destination-review-list">
                {reviews.length > 0 ? (
                  reviews.map((item) => (
                    <article className="traveler-destination-review-card" key={item.id}>
                      <div className="traveler-destination-review-card-head">
                        <div>
                          <p className="traveler-destination-review-destination">{destination?.name}</p>
                          <p className="traveler-destination-review-author">{item.user?.name || 'Traveler'}</p>
                        </div>
                        <p className="traveler-destination-review-stars">{'★'.repeat(item.rating)}{'☆'.repeat(5 - item.rating)}</p>
                      </div>
                      <p className="traveler-destination-review-copy">{item.review || 'No text provided.'}</p>
                      <p className="traveler-destination-review-date">{new Date(item.created_at).toLocaleDateString()}</p>
                    </article>
                  ))
                ) : (
                  <div className="ty-empty-state">No reviews yet.</div>
                )}
              </div>
            </article>
          </div>

          <aside className="traveler-destination-detail-aside">
            <article className="ty-card traveler-destination-detail-rating-card">
              <p className="traveler-destination-detail-rating-value">{averageRating}</p>
              <p className="traveler-destination-detail-rating-stars">★★★★★</p>
              <p className="traveler-destination-detail-rating-count">{reviewCount} reviews</p>

              <div className="traveler-destination-detail-rating-breakdown">
                {[5, 4, 3, 2, 1].map((value) => {
                  const row = summary?.rating_breakdown?.[String(value)] || { count: 0, percent: 0 };
                  return (
                    <div className="traveler-destination-detail-rating-row" key={value}>
                      <span>{value}</span>
                      <span className="traveler-destination-detail-rating-row-star">★</span>
                      <div className="traveler-destination-detail-rating-bar">
                        <div style={{ width: `${row.percent}%` }} />
                      </div>
                      <span>{row.percent}%</span>
                    </div>
                  );
                })}
              </div>
            </article>

            <article className="ty-card traveler-destination-detail-info-card">
              <dl>
                <div>
                  <dt>Category</dt>
                  <dd>{destination?.category || 'Leisure'}</dd>
                </div>
                <div>
                  <dt>Province</dt>
                  <dd>{destination?.province || 'CALABARZON'}</dd>
                </div>
                <div>
                  <dt>City</dt>
                  <dd>{destination?.city || 'N/A'}</dd>
                </div>
              </dl>
            </article>
          </aside>
        </section>
      </div>
    </DashboardShell>
  );
}
