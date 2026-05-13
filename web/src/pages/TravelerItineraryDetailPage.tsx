import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface ItineraryStop {
  id: number;
  title: string;
  stop_type: string | null;
  notes: string | null;
  start_time?: string | null;
  destination?: {
    city?: string | null;
    province?: string | null;
  } | null;
}

interface ItineraryDay {
  id: number;
  day_number: number;
  title: string | null;
  notes: string | null;
  stops: ItineraryStop[];
}

interface ItineraryDetail {
  id: number;
  title: string;
  destination_scope: string | null;
  source_type: string;
  trip_start_date: string | null;
  trip_end_date: string | null;
  total_days: number;
  budget_min: number | null;
  budget_max: number | null;
  estimated_budget?: {
    transport?: number;
    food?: number;
    fees?: number;
  } | null;
  traveler_profile_snapshot?: {
    travel_style?: string;
    interests?: string[];
  } | null;
  days: ItineraryDay[];
}

interface Recommendation {
  id: number;
  title?: string;
  description?: string | null;
  match_score?: number;
  match_percent?: number;
  cosine_similarity?: number;
  overlap_percent?: number;
  budget_fit?: 'within_budget' | 'over_budget' | 'unknown';
  agency_profile?: {
    id: number;
    agency_name?: string | null;
    province?: string | null;
  } | null;
}

interface DetailResponse {
  itinerary: ItineraryDetail;
  recommendations: Recommendation[];
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

function humanize(value: string) {
  return value.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
}

function budgetFitLabel(value?: 'within_budget' | 'over_budget' | 'unknown') {
  if (value === 'within_budget') return 'Within budget';
  if (value === 'over_budget') return 'Over budget';
  return 'Budget unknown';
}

function formatStopTime(value?: string | null) {
  if (!value) {
    return null;
  }

  const match = value.match(/^(\d{1,2}):(\d{2})/);
  if (!match) {
    return value;
  }

  const hours = Number(match[1]);
  const minutes = match[2];
  const suffix = hours >= 12 ? 'PM' : 'AM';
  const normalizedHours = hours % 12 || 12;

  return `${String(normalizedHours).padStart(2, '0')}:${minutes} ${suffix}`;
}

const FALLBACK_TIMES = ['07:00 AM', '10:00 AM', '12:00 PM', '03:00 PM', '06:00 PM'];

function stopBadgeClass(stopType: string | null) {
  if (stopType === 'adventure') return 'traveler-stop-badge type-adventure';
  if (stopType === 'food') return 'traveler-stop-badge type-food';
  if (stopType === 'leisure') return 'traveler-stop-badge type-leisure';
  return 'traveler-stop-badge type-default';
}

export function TravelerItineraryDetailPage() {
  const { itineraryId } = useParams();
  const [data, setData] = useState<DetailResponse | null>(null);
  const [activeDay, setActiveDay] = useState<number>(1);
  const [showAllAgencies, setShowAllAgencies] = useState(false);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    void api
      .get<DetailResponse>(`/api/v1/traveler/itineraries/${itineraryId}`)
      .then((response) => {
        setData(response.data);
        setActiveDay(response.data.itinerary.days[0]?.day_number ?? 1);
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [itineraryId]);

  if (!data && !error) {
    return (
      <DashboardShell eyebrow="Traveler Planner" title="Itinerary Details">
        <div className="ty-page" style={{ display: 'grid', gap: '1rem' }}>
          <div className="ty-skeleton" style={{ height: '80px', borderRadius: '10px' }} />
          <div className="two-column-feature" style={{ alignItems: 'start' }}>
            <div style={{ display: 'grid', gap: '0.75rem' }}>
              <div className="ty-skeleton" style={{ height: '56px', borderRadius: '0.75rem' }} />
              <div className="ty-skeleton" style={{ height: '44px', borderRadius: '0.75rem' }} />
              <div className="ty-skeleton" style={{ height: '280px', borderRadius: '1rem' }} />
            </div>
            <div style={{ display: 'grid', gap: '0.875rem' }}>
              <div className="ty-skeleton" style={{ height: '180px', borderRadius: '1rem' }} />
              <div className="ty-skeleton" style={{ height: '200px', borderRadius: '1rem' }} />
            </div>
          </div>
        </div>
      </DashboardShell>
    );
  }

  const itinerary = data?.itinerary;
  const recommendations = data?.recommendations ?? [];
  const estimated = itinerary?.estimated_budget || {};
  const transport = estimated.transport ?? 0;
  const food = estimated.food ?? 0;
  const fees = estimated.fees ?? 0;
  const estimatedTotal = transport + food + fees;
  const budgetPerPersonText = itinerary && (itinerary.budget_min || itinerary.budget_max)
    ? `to ₱${(itinerary.budget_max || itinerary.budget_min || 0).toLocaleString()} / person`
    : 'Flexible budget range';
  const travelStyle = humanize(itinerary?.traveler_profile_snapshot?.travel_style || 'balanced');
  const interests = (itinerary?.traveler_profile_snapshot?.interests || []).map(humanize);

  return (
    <DashboardShell eyebrow="Traveler Planner" title={itinerary?.title || 'Itinerary Details'}>
      <div className="ty-page" style={{ display: 'grid', gap: '1rem' }}>
        <section className="traveler-itinerary-detail-header">
          <div className="traveler-itinerary-detail-heading">
            <div className="traveler-itinerary-detail-title-row">
              <Link className="traveler-itinerary-detail-back" to="/traveler/itineraries">
                <Icon>
                  <path d="M15 18 9 12l6-6" />
                </Icon>
              </Link>
              <h1 className="traveler-itinerary-detail-title">{itinerary?.title}</h1>
            </div>

            <div className="traveler-itinerary-detail-meta">
              <span className="traveler-itinerary-detail-meta-item">
                <Icon>
                  <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                  <circle cx="12" cy="11" r="2.5" />
                </Icon>
                {itinerary?.destination_scope || 'CALABARZON'}
              </span>
              <span className="traveler-itinerary-detail-meta-item">
                <Icon>
                  <path d="M8 2v4M16 2v4" />
                  <rect x="3" y="6" width="18" height="15" rx="2" />
                </Icon>
                {itinerary?.trip_start_date ? new Date(itinerary.trip_start_date).toLocaleDateString() : 'Flexible date'}
                {itinerary?.trip_end_date ? ` - ${new Date(itinerary.trip_end_date).toLocaleDateString()}` : ''}
              </span>
              <span className="traveler-itinerary-detail-meta-item">
                <Icon>
                  <circle cx="12" cy="12" r="9" />
                  <path d="M12 7v5l3 2" />
                </Icon>
                {itinerary?.total_days || 0} day{(itinerary?.total_days || 0) > 1 ? 's' : ''}
              </span>
            </div>
          </div>

          <div className="traveler-itinerary-detail-actions">
            <button className="traveler-itinerary-detail-action traveler-itinerary-detail-action-secondary" onClick={() => navigator.clipboard.writeText(window.location.href)} type="button">
              <Icon>
                <circle cx="18" cy="5" r="3" />
                <circle cx="6" cy="12" r="3" />
                <circle cx="18" cy="19" r="3" />
                <path d="m8.7 10.7 6.6-3.4" />
                <path d="m8.7 13.3 6.6 3.4" />
              </Icon>
              Share
            </button>
            <Link className="traveler-itinerary-detail-action traveler-itinerary-detail-action-secondary" to={`/traveler/itineraries/${itineraryId}/edit`}>
              <Icon>
                <path d="m4 20 4.5-1 9-9a2.1 2.1 0 0 0-3-3l-9 9L4 20Z" />
                <path d="m13.5 6.5 3 3" />
              </Icon>
              Edit
            </Link>
            <button className="traveler-itinerary-detail-action traveler-itinerary-detail-action-primary" onClick={() => window.print()} type="button">
              <Icon>
                <path d="M12 4v9" />
                <path d="m8.5 10.5 3.5 3.5 3.5-3.5" />
                <path d="M5 18.5a1.5 1.5 0 0 0 1.5 1.5h11a1.5 1.5 0 0 0 1.5-1.5" />
              </Icon>
              Save PDF
            </button>
          </div>
        </section>

        <div className="two-column-feature" style={{ alignItems: 'start' }}>
          <div className="traveler-itinerary-detail-main">
            <section className="traveler-itinerary-source-banner">
              This itinerary was <strong>{itinerary?.source_type === 'ai_generated' ? 'AI-generated' : 'created'}</strong>
              {' '}based on your profile — <strong>{travelStyle}</strong>
              {interests.length > 0 ? ` style & ${interests.slice(0, 2).join(' + ')} interests.` : ' preferences.'}
            </section>

            <div className="traveler-day-tabs">
              {(itinerary?.days || []).map((day) => (
                <button
                  className={`traveler-day-tab${activeDay === day.day_number ? ' is-active' : ''}`}
                  key={day.id}
                  onClick={() => setActiveDay(day.day_number)}
                  type="button"
                >
                  Day {day.day_number}
                </button>
              ))}
            </div>

            {(itinerary?.days || []).map((day) =>
              activeDay === day.day_number ? (
                <article className="traveler-day-card" key={day.id}>
                  <h2 className="traveler-day-card-title">
                    Day {day.day_number}: {day.title || 'Itinerary Plan'}
                  </h2>

                  <div className="traveler-day-stops">
                    {day.stops.length > 0 ? (
                      day.stops.map((stop, index) => (
                        <div className="traveler-stop-block" key={stop.id}>
                          <p className="traveler-stop-time">
                            {formatStopTime(stop.start_time) || FALLBACK_TIMES[index] || 'Planned'}
                          </p>
                          <article className="traveler-stop-item">
                            <div className="traveler-stop-header">
                              <h3 className="traveler-stop-title">{stop.title}</h3>
                              <span className={stopBadgeClass(stop.stop_type)}>
                                {stop.stop_type ? humanize(stop.stop_type) : 'Stop'}
                              </span>
                            </div>
                            <p className="traveler-stop-location">
                              {stop.destination?.city || itinerary?.destination_scope}
                              {stop.destination?.province ? `, ${stop.destination.province}` : ''}
                            </p>
                            <p className="traveler-stop-notes">
                              {stop.notes || 'Planned stop for this itinerary day.'}
                            </p>
                          </article>
                        </div>
                      ))
                    ) : (
                      <div className="ty-empty-state">No stops added for this day yet.</div>
                    )}
                  </div>
                </article>
              ) : null
            )}
          </div>

          <aside className="traveler-itinerary-aside">
            <article className="traveler-budget-card">
              <h3>Estimated Budget</h3>
              <p className="traveler-budget-total">₱{estimatedTotal.toLocaleString()}</p>
              <p className="traveler-budget-subtitle">{budgetPerPersonText}</p>

              <div className="traveler-budget-lines">
                <div className="traveler-budget-line">
                  <span className="traveler-budget-line-label">Transport</span>
                  <span className="traveler-budget-line-value">₱{transport.toLocaleString()}</span>
                </div>
                <div className="traveler-budget-line">
                  <span className="traveler-budget-line-label">Food & Meals</span>
                  <span className="traveler-budget-line-value">₱{food.toLocaleString()}</span>
                </div>
                <div className="traveler-budget-line">
                  <span className="traveler-budget-line-label">Entrance Fees</span>
                  <span className="traveler-budget-line-value">₱{fees.toLocaleString()}</span>
                </div>
                <div className="traveler-budget-line">
                  <span className="traveler-budget-line-label">Accommodation (optional)</span>
                  <span className="traveler-budget-line-value">₱{Math.max(0, (itinerary?.budget_max || 0) - estimatedTotal).toLocaleString()}</span>
                </div>
              </div>
            </article>

            <div className="traveler-agency-recs">
              <div className="traveler-agency-recs-heading">
                <h3>Recommended Agencies</h3>
                <p>Agencies matched to this itinerary using CBF similarity.</p>
              </div>

              {recommendations.length > 0 ? (
                recommendations.map((item, index) => {
                  if (!showAllAgencies && index > 1) return null;
                  const matchPercent = item.match_percent ?? 0;

                  return (
                    <article className="traveler-agency-rec-card" key={item.id}>
                      <div className="traveler-agency-rec-top">
                        <span className="traveler-agency-rec-rank">#{index + 1}</span>
                        <span className="traveler-agency-rec-match">{matchPercent}% match</span>
                      </div>
                      <h4 className="traveler-agency-rec-name">{item.agency_profile?.agency_name || 'Verified Agency'}</h4>
                      <p className="traveler-agency-rec-province">{item.agency_profile?.province || 'CALABARZON'}</p>
                      <p className="traveler-agency-rec-package">{item.title || 'Suggested package'}</p>
                      <p className="traveler-agency-rec-province">
                        {item.overlap_percent ?? 0}% destination overlap · {budgetFitLabel(item.budget_fit)}
                      </p>
                      <p className="traveler-agency-rec-desc">{item.description || 'Specialized itinerary support for this route.'}</p>
                    </article>
                  );
                })
              ) : (
                <div className="ty-empty-state">No matching agencies yet.</div>
              )}

              {recommendations.length > 2 ? (
                <div className="traveler-agency-recs-more">
                  <button onClick={() => setShowAllAgencies((current) => !current)} type="button">
                    {showAllAgencies ? 'Show less agencies' : 'View all agencies →'}
                  </button>
                </div>
              ) : null}
            </div>
          </aside>
        </div>

        {error ? <p className="form-error">{error}</p> : null}
      </div>
    </DashboardShell>
  );
}
