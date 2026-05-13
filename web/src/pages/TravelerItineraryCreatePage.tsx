import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { useAuth } from '../auth/AuthProvider';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

const FORM_META_CACHE_PREFIX = 'tourlyyours.traveler.itinerary-form-meta';

interface FormMetaResponse {
  profile: {
    questionnaire_answers?: {
      travel_style?: string;
      interests?: string[];
    };
  } | null;
  scope_options: string[];
  reference_itinerary?: {
    id: number;
    title: string;
    summary: string | null;
    destination_scope: string | null;
    total_days: number | null;
    budget_min: number | null;
    budget_max: number | null;
  } | null;
}

interface CreateResponse {
  message: string;
  itinerary: {
    id: number;
  };
}

const interestOptions = [
  'Adventure',
  'Hiking',
  'Beaches and Islands',
  'Culture and Heritage',
  'Food and Dining',
  'Relaxation and Spa',
  'Eco and Nature',
];

function humanize(value: string) {
  return value.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
}

function Icon({ children }: { children: React.ReactNode }) {
  return (
    <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      {children}
    </svg>
  );
}

export function TravelerItineraryCreatePage() {
  const navigate = useNavigate();
  const { user } = useAuth();
  const [searchParams] = useSearchParams();
  const referenceId = searchParams.get('reference');
  const [scopeOptions, setScopeOptions] = useState<string[]>(['Batangas']);
  const [reference, setReference] = useState<FormMetaResponse['reference_itinerary']>(null);
  const [travelStyle, setTravelStyle] = useState('Balanced');
  const [interests, setInterests] = useState<string[]>([]);
  const [selectedTripInterests, setSelectedTripInterests] = useState<string[]>([]);
  const [form, setForm] = useState({
    title: '',
    destination_scope: 'Batangas',
    total_days: '3',
    trip_start_date: '',
    budget_min: '',
    budget_max: '',
    preferences: '',
  });
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);

  const applyMeta = (meta: FormMetaResponse) => {
    const defaultScope = meta.reference_itinerary?.destination_scope || meta.scope_options[0] || 'Batangas';
    const defaultDays = String(meta.reference_itinerary?.total_days || 3);
    const defaultTitle = `My ${defaultScope} Trip`;
    const normalizedInterests = (meta.profile?.questionnaire_answers?.interests || []).map(humanize);

    setScopeOptions(meta.scope_options.length > 0 ? meta.scope_options : ['Batangas']);
    setReference(meta.reference_itinerary || null);
    setTravelStyle(humanize(meta.profile?.questionnaire_answers?.travel_style || 'balanced'));
    setInterests(normalizedInterests);
    setSelectedTripInterests(
      normalizedInterests.filter((value) => interestOptions.includes(value)).length > 0
        ? normalizedInterests.filter((value) => interestOptions.includes(value))
        : interestOptions.slice(0, 3),
    );
    setForm({
      title: defaultTitle,
      destination_scope: defaultScope,
      total_days: defaultDays,
      trip_start_date: '',
      budget_min: meta.reference_itinerary?.budget_min?.toString() || '',
      budget_max: meta.reference_itinerary?.budget_max?.toString() || '',
      preferences: '',
    });
  };

  useEffect(() => {
    const params = referenceId ? { reference: referenceId } : undefined;
    const cacheKey = `${FORM_META_CACHE_PREFIX}:${referenceId || 'default'}`;
    const cached = window.sessionStorage.getItem(cacheKey);

    if (cached) {
      try {
        applyMeta(JSON.parse(cached) as FormMetaResponse);
      } catch {
        window.sessionStorage.removeItem(cacheKey);
      }
    }

    void api
      .get<FormMetaResponse>('/api/v1/traveler/itineraries/form-meta', { params })
      .then((response) => {
        applyMeta(response.data);
        window.sessionStorage.setItem(cacheKey, JSON.stringify(response.data));
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [referenceId]);

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const selectedInterestNote =
        selectedTripInterests.length > 0 ? `Selected interests: ${selectedTripInterests.join(', ')}` : '';
      const mergedPreferences = [form.preferences.trim(), selectedInterestNote].filter(Boolean).join('\n');

      const response = await api.post<CreateResponse>('/api/v1/traveler/itineraries', {
        title: form.title,
        destination_scope: form.destination_scope,
        total_days: Number(form.total_days),
        trip_start_date: form.trip_start_date || null,
        budget_min: form.budget_min ? Number(form.budget_min) : null,
        budget_max: form.budget_max ? Number(form.budget_max) : null,
        preferences: mergedPreferences || null,
        reference_itinerary_id: reference?.id || null,
      });

      setStatus(response.data.message);
      navigate(`/traveler/itineraries/${response.data.itinerary.id}`);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  const firstName = user?.name.split(' ')[0] || 'Traveler';
  const profileInterestSummary = interests.slice(0, 2).join(' and ');
  const selectedInterests = useMemo(() => selectedTripInterests, [selectedTripInterests]);

  const toggleInterest = (tag: string) => {
    setSelectedTripInterests((current) => (current.includes(tag) ? current.filter((item) => item !== tag) : [...current, tag]));
  };

  return (
    <DashboardShell eyebrow="Traveler Planner" title="AI Itinerary Generator">
      <div className="itinerary-planner-page">
        <section className="itinerary-planner-hero">
          <div className="itinerary-planner-hero-copy">
            <p className="itinerary-planner-kicker">AI Trip Builder</p>
            <h1>Design a smarter CALABARZON route</h1>
            <p>
              Build an itinerary that adapts to your destination, timing, budget, and travel profile without starting from a blank page.
            </p>
          </div>

          <div className="itinerary-planner-hero-summary">
            <article className="itinerary-planner-summary-card">
              <span>Travel style</span>
              <strong>{travelStyle}</strong>
            </article>
            <article className="itinerary-planner-summary-card">
              <span>Primary interests</span>
              <strong>{profileInterestSummary || 'Adventure and Food Dining'}</strong>
            </article>
            <article className="itinerary-planner-summary-card">
              <span>Output</span>
              <strong>Editable day-by-day plan</strong>
            </article>
          </div>
        </section>

        {reference ? (
          <section className="itinerary-reference-card">
            <div className="itinerary-reference-top">
              <div>
                <p className="itinerary-reference-kicker">Community Reference</p>
                <h2>{reference.title}</h2>
                <span>
                  {reference.destination_scope || 'CALABARZON'} • {reference.total_days ? `${reference.total_days} days` : 'Flexible days'}
                </span>
              </div>
              <div className="itinerary-reference-badge">Using shared itinerary as baseline</div>
            </div>
            <p className="itinerary-reference-copy">
              {reference.summary || 'This community itinerary will be used as a planning reference for your AI-generated route.'}
            </p>
          </section>
        ) : null}

        <div className="itinerary-planner-grid">
          <form className="itinerary-planner-form" id="itinerary-form" onSubmit={handleSubmit}>
            <section className="itinerary-form-section">
              <div className="itinerary-form-heading">
                <div>
                  <h2>Trip setup</h2>
                  <p>Start with the key trip details so the itinerary engine can shape the route correctly.</p>
                </div>
                <div className="itinerary-form-step">Step 1</div>
              </div>

              <label className="itinerary-field">
                <span>Trip Name</span>
                <input
                  className="ty-input"
                  maxLength={255}
                  onChange={(event) => setForm((current) => ({ ...current, title: event.target.value }))}
                  placeholder="e.g. Batangas Weekend Escape"
                  required
                  value={form.title}
                />
              </label>

              <div className="itinerary-field-grid itinerary-field-grid-primary">
                <label className="itinerary-field itinerary-field-icon">
                  <span>Destination / Region</span>
                  <div className="itinerary-field-control">
                    <Icon>
                      <path d="M12 21s7-5 7-10a7 7 0 1 0-14 0c0 5 7 10 7 10Z" />
                      <circle cx="12" cy="11" r="2.5" />
                    </Icon>
                    <input
                      className="ty-input"
                      list="destination_scope_options"
                      onBlur={() => {
                        if (!form.title.trim() || /^My\s.+\sTrip$/i.test(form.title.trim())) {
                          setForm((current) => ({ ...current, title: `My ${current.destination_scope || 'CALABARZON'} Trip` }));
                        }
                      }}
                      onChange={(event) => setForm((current) => ({ ...current, destination_scope: event.target.value }))}
                      required
                      value={form.destination_scope}
                    />
                  </div>
                  <datalist id="destination_scope_options">
                    {scopeOptions.map((option) => (
                      <option key={option} value={option} />
                    ))}
                  </datalist>
                </label>

                <label className="itinerary-field">
                  <span>Duration (days)</span>
                  <input
                    className="ty-input"
                    max="14"
                    min="1"
                    onChange={(event) => setForm((current) => ({ ...current, total_days: event.target.value }))}
                    required
                    type="number"
                    value={form.total_days}
                  />
                </label>

                <label className="itinerary-field">
                  <span>Start Date</span>
                  <input
                    className="ty-input"
                    onChange={(event) => setForm((current) => ({ ...current, trip_start_date: event.target.value }))}
                    type="date"
                    value={form.trip_start_date}
                  />
                </label>
              </div>
            </section>

            <section className="itinerary-form-section">
              <div className="itinerary-form-heading">
                <div>
                  <h2>Budget and preferences</h2>
                  <p>Set the spending range and flavor of the trip so the result feels more usable immediately.</p>
                </div>
                <div className="itinerary-form-step">Step 2</div>
              </div>

              <div className="itinerary-budget-shell">
                <div className="itinerary-field-grid">
                  <label className="itinerary-field">
                    <span>Budget Min (PHP)</span>
                    <input
                      className="ty-input"
                      min="0"
                      onChange={(event) => setForm((current) => ({ ...current, budget_min: event.target.value }))}
                      step="100"
                      type="number"
                      value={form.budget_min}
                    />
                  </label>
                  <label className="itinerary-field">
                    <span>Budget Max (PHP)</span>
                    <input
                      className="ty-input"
                      min="0"
                      onChange={(event) => setForm((current) => ({ ...current, budget_max: event.target.value }))}
                      step="100"
                      type="number"
                      value={form.budget_max}
                    />
                  </label>
                </div>
              </div>

              <div className="itinerary-interest-label">
                <Icon>
                  <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0l-7.2-7.2a2 2 0 0 1 0-2.8l7.2-7.2a2 2 0 0 1 2.8 0l7.2 7.2a2 2 0 0 1 0 2.8Z" />
                  <circle cx="8.5" cy="8.5" r="1" />
                </Icon>
                <span>Travel Interests for This Trip</span>
              </div>

              <div className="itinerary-interest-cloud">
                {interestOptions.map((tag) => (
                  <button
                    className={selectedInterests.includes(tag) ? 'itinerary-interest-chip itinerary-interest-chip-active' : 'itinerary-interest-chip'}
                    key={tag}
                    onClick={() => toggleInterest(tag)}
                    type="button"
                  >
                    {tag}
                  </button>
                ))}
              </div>

              <label className="itinerary-field">
                <span>Additional Notes</span>
                <textarea
                  className="ty-input itinerary-notes"
                  onChange={(event) => setForm((current) => ({ ...current, preferences: event.target.value }))}
                  placeholder="Include a waterfall stop, slower pace, local food crawl, or mobility needs."
                  rows={4}
                  value={form.preferences}
                />
              </label>
            </section>

            <section className="itinerary-submit-strip">
              <div className="itinerary-submit-note">
                Budget estimates are directional guidance based on typical CALABARZON travel costs and may shift by season, route, and activity mix.
              </div>

              {status ? <p className="form-success">{status}</p> : null}
              {error ? <p className="form-error">{error}</p> : null}

              <button className="itinerary-generate-button" disabled={isSaving} type="submit">
                <Icon>
                  <path d="M12 3v5" />
                  <path d="M12 16v5" />
                  <path d="M4.2 6.2 7.7 9.7" />
                  <path d="m16.3 14.3 3.5 3.5" />
                  <path d="M3 12h5" />
                  <path d="M16 12h5" />
                  <path d="m4.2 17.8 3.5-3.5" />
                  <path d="m16.3 9.7 3.5-3.5" />
                </Icon>
                {isSaving ? 'Generating itinerary…' : 'Generate My Itinerary'}
              </button>
            </section>
          </form>

          <aside className="itinerary-planner-aside">
            <article className="itinerary-aside-card itinerary-aside-card-profile">
              <div className="itinerary-aside-icon">
                <Icon>
                  <path d="m12 3 1.9 4.6L18 9.5l-4.1 1.9L12 16l-1.9-4.6L6 9.5l4.1-1.9L12 3Z" />
                  <path d="m5 18 .9 2.1L8 21l-2.1.9L5 24l-.9-2.1L2 21l2.1-.9L5 18Z" />
                </Icon>
              </div>
              <div>
                <h3>Generated around your profile</h3>
                <p>
                  {firstName}, your <strong>{travelStyle}</strong>
                  {profileInterestSummary ? (
                    <>
                      {' '}style and <strong>{profileInterestSummary}</strong> interests
                    </>
                  ) : (
                    ' preferences'
                  )}{' '}
                  will shape the route, pacing, and recommendations.
                </p>
              </div>
            </article>

            <article className="itinerary-aside-card">
              <h3>What you’ll get</h3>
              <div className="itinerary-feature-list">
                <div>
                  <span>1</span>
                  <p>Day-by-day stops that match the trip length and destination scope.</p>
                </div>
                <div>
                  <span>2</span>
                  <p>Budget-aware suggestions tuned to your minimum and maximum range.</p>
                </div>
                <div>
                  <span>3</span>
                  <p>An editable itinerary you can refine later without starting over.</p>
                </div>
              </div>
            </article>

            <article className="itinerary-aside-card itinerary-aside-card-tips">
              <h3>Quick planning tips</h3>
              <ul className="itinerary-tip-list">
                <li>Use a specific town or province for sharper recommendations.</li>
                <li>Weekend escapes usually work best at 2 to 3 days.</li>
                <li>Use notes for pace, food preferences, and accessibility needs.</li>
              </ul>
            </article>
          </aside>
        </div>
      </div>
    </DashboardShell>
  );
}
