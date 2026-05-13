import { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface CommunityStop {
  id: number;
  title: string;
  stop_type: string | null;
  notes: string | null;
  start_time?: string | null;
  destination?: {
    name?: string | null;
    province?: string | null;
  } | null;
}

interface CommunityDay {
  id: number;
  day_number: number;
  title: string | null;
  stops: CommunityStop[];
}

interface CommunityItinerary {
  id: number;
  title: string;
  summary: string | null;
  destination_scope: string | null;
  total_days: number | null;
  budget_min: number | null;
  budget_max: number | null;
  user?: { name?: string };
  days: CommunityDay[];
}

interface CommunityDetailResponse {
  itinerary: CommunityItinerary;
  can_save: boolean;
}

interface RecommendedAgency {
  id: number;
  agency_name: string;
  province: string | null;
  description?: string | null;
  match_percent?: number;
  cosine_similarity?: number;
  overlap_percent?: number;
  budget_fit?: 'within_budget' | 'over_budget' | 'unknown';
  packages?: Array<{
    id: number;
    title: string;
  }>;
}

interface AgenciesResponse {
  data: RecommendedAgency[];
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg
      aria-hidden="true"
      fill="none"
      height="1.25rem"
      stroke="currentColor"
      strokeWidth="2"
      style={{ flexShrink: 0 }}
      viewBox="0 0 24 24"
      width="1.25rem"
    >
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

export function TravelerCommunityItineraryDetailPage() {
  const navigate = useNavigate();
  const { itineraryId } = useParams();
  const [data, setData] = useState<CommunityDetailResponse | null>(null);
  const [activeDay, setActiveDay] = useState<number>(1);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);
  const [recommendedAgencies, setRecommendedAgencies] = useState<RecommendedAgency[]>([]);

  useEffect(() => {
    void Promise.all([
      api.get<CommunityDetailResponse>(`/api/v1/traveler/community-itineraries/${itineraryId}`),
      api.get<AgenciesResponse>('/api/v1/traveler/agencies'),
    ])
      .then(([detailResponse, agenciesResponse]) => {
        setData(detailResponse.data);
        setActiveDay(detailResponse.data.itinerary.days[0]?.day_number ?? 1);
        setRecommendedAgencies(agenciesResponse.data.data.slice(0, 2));
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [itineraryId]);

  const handleSave = async () => {
    setIsSaving(true);
    setError(null);

    try {
      const response = await api.post<{ itinerary: { id: number } }>(`/api/v1/traveler/community-itineraries/${itineraryId}/save`);
      navigate(`/traveler/itineraries/${response.data.itinerary.id}`);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  const itinerary = data?.itinerary;
  const duration = itinerary?.total_days ?? itinerary?.days.length ?? 0;
  const budgetMin = itinerary?.budget_min ?? 0;
  const budgetMax = itinerary?.budget_max ?? budgetMin;
  const budgetBase = Math.max(budgetMax, budgetMin, 1);
  const budgetBreakdown = [
    ['Transport', Math.round(budgetBase * 0.3)],
    ['Food & Meals', Math.round(budgetBase * 0.25)],
    ['Entrance Fees', Math.round(budgetBase * 0.2)],
    ['Accommodation (optional)', Math.round(budgetBase * 0.25)],
  ];

  return (
    <DashboardShell eyebrow="Community Plans" title={itinerary?.title || 'Community Itinerary'}>
      {!data && !error ? (
        <div className="ty-page">
          <div className="ty-card">Loading itinerary…</div>
        </div>
      ) : (
        <div className="ty-page" style={{ display: 'grid', gap: '1rem' }}>
          <section style={{ display: 'flex', flexWrap: 'wrap', alignItems: 'flex-start', justifyContent: 'space-between', gap: '0.75rem' }}>
            <div style={{ display: 'grid', gap: '0.375rem' }}>
              <div style={{ paddingLeft: '3rem', display: 'flex', flexWrap: 'wrap', gap: '0.5rem', fontSize: '0.875rem' }}>
                <span style={{ display: 'inline-flex', borderRadius: '999px', background: '#ecfdf5', padding: '0.125rem 0.625rem', fontSize: '11px', fontWeight: 700, letterSpacing: '0.06em', color: '#047857' }}>Community</span>
                <span style={{ color: '#64748b' }}>by {itinerary?.user?.name || 'Traveler'}</span>
              </div>

              <div style={{ display: 'grid', gridTemplateColumns: '36px minmax(0,1fr)', gap: '0.75rem', alignItems: 'start' }}>
                <Link to="/traveler/community-itineraries" style={{ display: 'inline-flex', width: '2.25rem', height: '2.25rem', alignItems: 'center', justifyContent: 'center', borderRadius: '999px', border: '1px solid #cbd5e1', background: 'white', color: '#475569' }}>
                  <Icon><path d="m15 18-6-6 6-6" /></Icon>
                </Link>
                <div>
                  <h1 style={{ fontSize: '1.875rem', fontWeight: 700, lineHeight: 1.1, color: '#0f172a' }}>{itinerary?.title}</h1>
                  <div style={{ display: 'flex', flexWrap: 'wrap', alignItems: 'center', gap: '1rem', marginTop: '0.25rem', fontSize: '0.875rem', color: '#475569' }}>
                    <p style={{ display: 'inline-flex', alignItems: 'center', gap: '0.375rem' }}><Icon><path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" /><circle cx="12" cy="11" r="2.5" /></Icon>{itinerary?.destination_scope || 'CALABARZON'}</p>
                    <p style={{ display: 'inline-flex', alignItems: 'center', gap: '0.375rem' }}><Icon><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></Icon>{duration > 0 ? `${duration} days` : 'Flexible date'}</p>
                    <p style={{ display: 'inline-flex', alignItems: 'center', gap: '0.375rem' }}><Icon><rect x="3" y="6" width="18" height="12" rx="2" /><circle cx="12" cy="12" r="2.5" /></Icon>Est. ₱{budgetMin.toLocaleString()}–{budgetMax.toLocaleString()}</p>
                  </div>
                </div>
              </div>
            </div>

            <div style={{ display: 'flex', flexWrap: 'wrap', alignItems: 'center', gap: '0.5rem' }}>
              <Link className="ty-btn-secondary" style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem' }} to={`/traveler/itineraries/create?reference=${itineraryId}`}>
                <Icon>
                  <path d="M8 7V3.5A1.5 1.5 0 0 1 9.5 2h9A1.5 1.5 0 0 1 20 3.5v13a1.5 1.5 0 0 1-1.5 1.5H15" />
                  <path d="M8 6.5h7" />
                  <path d="M8 10h7" />
                  <path d="M8 13.5h4.5" />
                  <path d="M4 8.5h6A1.5 1.5 0 0 1 11.5 10v10A1.5 1.5 0 0 1 10 21.5H4A1.5 1.5 0 0 1 2.5 20V10A1.5 1.5 0 0 1 4 8.5Z" />
                </Icon>
                Use as Reference
              </Link>
              {data?.can_save ? (
                <button className="ty-btn-primary" disabled={isSaving} onClick={() => void handleSave()} style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem' }} type="button">
                  <Icon>
                    <path d="M6 3.5h9l3 3V20a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V3.5Z" />
                    <path d="M9 3.5V8h6V3.5" />
                    <path d="M9 14h6" />
                  </Icon>
                  {isSaving ? 'Saving…' : 'Save to My Itineraries'}
                </button>
              ) : null}
            </div>
          </section>

          <section className="two-column-feature" style={{ alignItems: 'start' }}>
            <div style={{ display: 'grid', gap: '0.75rem' }}>
              <div style={{ borderRadius: '1rem', border: '1px solid #a7f3d0', background: '#ecfdf5', padding: '0.75rem 1rem' }}>
                <p style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', fontSize: '1.05rem', fontWeight: 600, color: '#047857' }}>
                  <Icon><path d="M3 6a2 2 0 0 1 2-2h5v16H5a2 2 0 0 0-2 2V6Z" /><path d="M21 6a2 2 0 0 0-2-2h-5v16h5a2 2 0 0 1 2 2V6Z" /></Icon>
                  Itinerary Summary
                </p>
                <p style={{ marginTop: '0.5rem', fontSize: '1.02rem', lineHeight: 1.9, color: '#334155' }}>
                  {itinerary?.summary || 'This itinerary was created using your profile preferences.'}
                </p>
              </div>

              <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.5rem' }}>
                {(itinerary?.days || []).map((day) => (
                  <button
                    key={day.id}
                    onClick={() => setActiveDay(day.day_number)}
                    style={{
                      borderRadius: '1rem',
                      border: activeDay === day.day_number ? '1px solid #2452C8' : '1px solid #cbd5e1',
                      background: activeDay === day.day_number ? '#2452C8' : 'white',
                      color: activeDay === day.day_number ? 'white' : '#475569',
                      padding: '0.375rem 1rem',
                      fontSize: '0.875rem',
                      fontWeight: 600,
                      cursor: 'pointer',
                    }}
                    type="button"
                  >
                    Day {day.day_number}
                  </button>
                ))}
              </div>

              {(itinerary?.days || []).map((day) => (
                activeDay === day.day_number ? (
                  <article key={day.id} className="ty-card">
                    <h2 style={{ fontSize: '1.125rem', fontWeight: 700, color: '#0f172a' }}>Day {day.day_number}: {day.title || `Day ${day.day_number} Plan`}</h2>
                    <div style={{ display: 'grid', gap: '0.75rem', marginTop: '0.75rem' }}>
                      {day.stops.length > 0 ? day.stops.map((stop) => {
                        const timeLabel = stop.start_time || 'Flexible';
                        const locationLabel = stop.destination?.name ? `${stop.destination.name}${stop.destination.province ? `, ${stop.destination.province}` : ''}` : (itinerary?.destination_scope || 'CALABARZON');
                        const typeLabel = humanize(stop.stop_type || 'Destination');
                        return (
                          <div key={stop.id} style={{ display: 'grid', gap: '0.5rem' }}>
                            <div style={{ paddingTop: '0.25rem', fontSize: '0.875rem', fontWeight: 600, color: '#2452C8' }}>{timeLabel}</div>
                            <article style={{ borderRadius: '0.75rem', border: '1px solid #e2e8f0', background: '#f8fafc', padding: '0.75rem' }}>
                              <div style={{ display: 'flex', alignItems: 'flex-start', justifyContent: 'space-between', gap: '0.5rem' }}>
                                <h3 style={{ fontSize: '1.25rem', fontWeight: 700, color: '#0f172a' }}>{stop.title}</h3>
                                <span style={{ display: 'inline-flex', borderRadius: '999px', border: '1px solid #cbd5e1', background: '#f1f5f9', padding: '0.125rem 0.5rem', fontSize: '0.75rem', fontWeight: 600, color: '#475569' }}>{typeLabel}</span>
                              </div>
                              <p style={{ marginTop: '0.125rem', fontSize: '0.875rem', color: '#64748b' }}>{locationLabel}</p>
                              <p style={{ marginTop: '0.5rem', fontSize: '0.875rem', lineHeight: 1.7, color: '#475569' }}>{stop.notes || `Stopover at ${locationLabel}.`}</p>
                            </article>
                          </div>
                        );
                      }) : <div className="ty-empty-state">No day-by-day plan is available for this itinerary yet.</div>}
                    </div>
                  </article>
                ) : null
              ))}
            </div>

            <aside style={{ display: 'grid', gap: '0.875rem' }}>
              <article className="ty-card">
                <h3 style={{ fontSize: '1.125rem', fontWeight: 700, color: '#0f172a' }}>Estimated Budget</h3>
                <p style={{ marginTop: '0.25rem', fontSize: '1.875rem', fontWeight: 700, color: '#2452C8' }}>₱{budgetMin.toLocaleString() || budgetBase.toLocaleString()}</p>
                <p style={{ marginTop: '0.25rem', fontSize: '0.875rem', color: '#64748b' }}>to ₱{budgetMax.toLocaleString() || budgetBase.toLocaleString()} / person</p>
                <div style={{ display: 'grid', gap: '0.375rem', marginTop: '0.75rem', paddingBottom: '0.75rem', borderBottom: '1px solid #e2e8f0', fontSize: '0.875rem' }}>
                  {budgetBreakdown.map(([label, amount]) => (
                    <p key={label} style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', gap: '0.75rem', color: '#334155' }}>
                      <span>{label}</span>
                      <span style={{ fontWeight: 600, color: '#0f172a' }}>₱{amount.toLocaleString()}</span>
                    </p>
                  ))}
                </div>
                <p style={{ marginTop: '0.5rem', fontSize: '0.875rem', color: '#64748b' }}>Approximate estimates only. Actual costs may vary.</p>
              </article>

              <section style={{ display: 'grid', gap: '0.625rem' }}>
                <h3 style={{ fontSize: '1.125rem', fontWeight: 700, color: '#0f172a' }}>Recommended Agencies</h3>
                <p style={{ fontSize: '0.875rem', color: '#64748b' }}>Agencies matched to this itinerary using CBF similarity.</p>
                {recommendedAgencies.length > 0 ? recommendedAgencies.map((agency, index) => (
                  <article key={agency.id} style={{ borderRadius: '1rem', border: '1px solid #e2e8f0', background: 'white', padding: '0.875rem' }}>
                    <div style={{ display: 'flex', alignItems: 'flex-start', justifyContent: 'space-between', gap: '0.5rem' }}>
                      <span style={{ display: 'inline-flex', borderRadius: '999px', background: '#eff6ff', padding: '0.125rem 0.5rem', fontSize: '0.875rem', fontWeight: 600, color: '#2452C8' }}>#{index + 1}</span>
                      <span style={{ display: 'inline-flex', borderRadius: '999px', background: '#eff6ff', padding: '0.125rem 0.5rem', fontSize: '0.875rem', fontWeight: 600, color: '#2452C8' }}>{agency.match_percent ?? 0}% match</span>
                    </div>
                    <p style={{ marginTop: '0.5rem', fontSize: '1rem', fontWeight: 700, color: '#0f172a' }}>{agency.agency_name}</p>
                    <p style={{ fontSize: '0.875rem', color: '#64748b' }}>{agency.province || 'CALABARZON'}</p>
                    <p style={{ marginTop: '0.125rem', fontSize: '0.875rem', fontWeight: 500, color: '#2452C8' }}>{agency.packages?.[0]?.title || 'Suggested package'}</p>
                    <p style={{ marginTop: '0.125rem', fontSize: '0.8rem', color: '#64748b' }}>
                      {agency.overlap_percent ?? 0}% destination overlap · {budgetFitLabel(agency.budget_fit)}
                    </p>
                    <p style={{ marginTop: '0.375rem', fontSize: '0.875rem', lineHeight: 1.7, color: '#475569' }}>{agency.description || `Province-focused package coverage for ${itinerary?.destination_scope || 'CALABARZON'} travelers.`}</p>
                    <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginTop: '0.5rem', fontSize: '0.875rem' }}>
                      <p style={{ fontWeight: 600, color: '#334155' }}>★ {(4 + ((agency.match_percent ?? 0) / 100)).toFixed(1)}</p>
                      <Link style={{ fontWeight: 600, color: '#2452C8' }} to={`/traveler/agencies/${agency.id}`}>View Agency →</Link>
                    </div>
                  </article>
                )) : <div className="ty-empty-state">No matching agencies yet.</div>}

                <Link style={{ display: 'inline-flex', justifyContent: 'flex-end', fontSize: '0.875rem', fontWeight: 600, color: '#2452C8' }} to="/traveler/agencies">
                  View all agencies →
                </Link>
              </section>
            </aside>
          </section>

          {error ? <p className="form-error">{error}</p> : null}
        </div>
      )}
    </DashboardShell>
  );
}
