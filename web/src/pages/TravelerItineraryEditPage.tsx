import { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface ItineraryDestination {
  id: number;
  name: string;
  city?: string | null;
  province?: string | null;
}

interface ItineraryStop {
  id: number;
  title: string;
  stop_type?: string | null;
  start_time?: string | null;
  notes?: string | null;
  destination?: ItineraryDestination | null;
}

interface ItineraryDay {
  id: number;
  day_number?: number;
  title?: string | null;
  stops: ItineraryStop[];
}

interface ItineraryDetail {
  id: number;
  title: string;
  destination_scope: string | null;
  trip_start_date: string | null;
  trip_end_date: string | null;
  budget_min: number | null;
  budget_max: number | null;
  travel_pace: string | null;
  ai_context?: {
    preferences?: string | null;
  };
  days: ItineraryDay[];
}

interface DetailResponse {
  itinerary: ItineraryDetail;
}

interface FormMetaResponse {
  scope_options: string[];
  destination_options: ItineraryDestination[];
}

interface EditableStop {
  id?: number;
  destination_id: string;
  destination_label: string;
  start_time: string;
}

interface EditableDay {
  id: number;
  day_number: number;
  title: string;
  stops: EditableStop[];
}

function destinationLabel(destination: ItineraryDestination) {
  const location = [destination.city, destination.province].filter(Boolean).join(', ');

  return location ? `${destination.name} - ${location}` : destination.name;
}

function timeInputValue(value?: string | null) {
  return value ? value.slice(0, 5) : '';
}

function deriveScopeFromDestinations(destinationIds: number[], destinationOptions: ItineraryDestination[]) {
  const optionsById = new Map(destinationOptions.map((item) => [item.id, item]));
  const scope = destinationIds
    .map((id) => optionsById.get(id))
    .filter((item): item is ItineraryDestination => Boolean(item))
    .map((item) => item.city || item.province)
    .filter((item): item is string => Boolean(item))
    .filter((item, index, values) => values.findIndex((candidate) => candidate.toLowerCase() === item.toLowerCase()) === index);

  return scope.join(', ');
}

function normalizeScopeTerms(value: string) {
  return value
    .split(',')
    .map((part) => part.trim().toLowerCase())
    .filter(Boolean);
}

function matchesScope(destination: ItineraryDestination, scopeTerms: string[]) {
  if (scopeTerms.length === 0 || scopeTerms.includes('calabarzon')) {
    return true;
  }

  const fields = [destination.name, destination.city, destination.province]
    .filter(Boolean)
    .map((item) => String(item).trim().toLowerCase());

  return scopeTerms.some((scope) => fields.includes(scope));
}

export function TravelerItineraryEditPage() {
  const navigate = useNavigate();
  const { itineraryId } = useParams();
  const [scopeOptions, setScopeOptions] = useState<string[]>([]);
  const [destinationOptions, setDestinationOptions] = useState<ItineraryDestination[]>([]);
  const [editableDays, setEditableDays] = useState<EditableDay[]>([]);
  const [activeDay, setActiveDay] = useState<number>(1);
  const [form, setForm] = useState({
    title: '',
    travel_pace: '',
    destination_scope: '',
    trip_start_date: '',
    trip_end_date: '',
    budget_min: '',
    budget_max: '',
    preferences: '',
  });
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);

  useEffect(() => {
    void Promise.all([
      api.get<DetailResponse>(`/api/v1/traveler/itineraries/${itineraryId}`),
      api.get<FormMetaResponse>('/api/v1/traveler/itineraries/form-meta'),
    ])
      .then(([detailResponse, metaResponse]) => {
        const itinerary = detailResponse.data.itinerary;
        const dedupedDestinations = itinerary.days
          .flatMap((day) => day.stops)
          .map((stop) => stop.destination)
          .filter((destination): destination is ItineraryDestination => Boolean(destination))
          .filter((destination, index, items) => items.findIndex((candidate) => candidate.id === destination.id) === index);
        const mergedDestinationOptions = [...metaResponse.data.destination_options];

        dedupedDestinations.forEach((destination) => {
          if (!mergedDestinationOptions.some((option) => option.id === destination.id)) {
            mergedDestinationOptions.push(destination);
          }
        });

        setScopeOptions(metaResponse.data.scope_options);
        setDestinationOptions(mergedDestinationOptions);
        setEditableDays(
          itinerary.days.map((day, index) => ({
            id: day.id,
            day_number: day.day_number || index + 1,
            title: day.title || `Day ${day.day_number || index + 1}`,
            stops: day.stops
              .filter((stop) => stop.destination?.id)
              .map((stop) => ({
                id: stop.id,
                destination_id: String(stop.destination?.id || ''),
                destination_label: stop.destination ? destinationLabel(stop.destination) : stop.title,
                start_time: timeInputValue(stop.start_time),
              })),
          })),
        );
        setActiveDay(itinerary.days[0]?.day_number || 1);
        setForm({
          title: itinerary.title,
          travel_pace: itinerary.travel_pace || '',
          destination_scope: itinerary.destination_scope || '',
          trip_start_date: itinerary.trip_start_date || '',
          trip_end_date: itinerary.trip_end_date || '',
          budget_min: itinerary.budget_min?.toString() || '',
          budget_max: itinerary.budget_max?.toString() || '',
          preferences: itinerary.ai_context?.preferences || '',
        });
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, [itineraryId]);

  const findDestination = (destinationId: string) => destinationOptions.find((option) => option.id === Number(destinationId));
  const scopeTerms = normalizeScopeTerms(form.destination_scope);
  const scopedDestinationOptions = destinationOptions.filter((option) => matchesScope(option, scopeTerms));

  const allSelectedDestinationIds = Array.from(
    new Set(
      editableDays.flatMap((day) =>
        day.stops
          .map((stop) => Number(stop.destination_id))
          .filter((value) => value > 0),
      ),
    ),
  );

  const syncScopeWithDestinations = (nextDestinationIds: number[]) => {
    const derivedScope = deriveScopeFromDestinations(nextDestinationIds, destinationOptions);

    if (derivedScope) {
      setForm((current) => ({ ...current, destination_scope: derivedScope }));
    }
  };

  const updateDayStop = (dayId: number, stopIndex: number, updates: Partial<EditableStop>) => {
    setEditableDays((current) => {
      const nextDays = current.map((day) =>
        day.id === dayId
          ? {
              ...day,
              stops: day.stops.map((stop, index) => (index === stopIndex ? { ...stop, ...updates } : stop)),
            }
          : day,
      );

      const nextDestinationIds = Array.from(
        new Set(
          nextDays.flatMap((day) =>
            day.stops
              .map((stop) => Number(stop.destination_id))
              .filter((value) => value > 0),
          ),
        ),
      );

      syncScopeWithDestinations(nextDestinationIds);

      return nextDays;
    });
  };

  const removeDayStop = (dayId: number, stopIndex: number) => {
    setEditableDays((current) => {
      const nextDays = current.map((day) =>
        day.id === dayId
          ? {
              ...day,
              stops: day.stops.filter((_, index) => index !== stopIndex),
            }
          : day,
      );

      const nextDestinationIds = Array.from(
        new Set(
          nextDays.flatMap((day) =>
            day.stops
              .map((stop) => Number(stop.destination_id))
              .filter((value) => value > 0),
          ),
        ),
      );

      syncScopeWithDestinations(nextDestinationIds);

      return nextDays;
    });
  };

  const addDayStop = (dayId: number) => {
    setEditableDays((current) =>
      current.map((day) =>
        day.id === dayId
          ? {
              ...day,
              stops: [...day.stops, { destination_id: '', destination_label: '', start_time: '' }],
            }
          : day,
      ),
    );
  };

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    const normalizedDays = editableDays.map((day) => ({
      id: day.id,
      stops: day.stops
        .filter((stop) => stop.destination_id)
        .map((stop) => ({
          ...(stop.id ? { id: stop.id } : {}),
          destination_id: Number(stop.destination_id),
          start_time: stop.start_time || null,
        })),
    }));
    const normalizedDestinationIds = Array.from(
      new Set(normalizedDays.flatMap((day) => day.stops.map((stop) => stop.destination_id))),
    );

    try {
      const response = await api.put<{ message: string }>(`/api/v1/traveler/itineraries/${itineraryId}`, {
        title: form.title,
        destination_scope: form.destination_scope,
        destination_ids: normalizedDestinationIds,
        days: normalizedDays,
        trip_start_date: form.trip_start_date || null,
        trip_end_date: form.trip_end_date || null,
        budget_min: form.budget_min ? Number(form.budget_min) : null,
        budget_max: form.budget_max ? Number(form.budget_max) : null,
        travel_pace: form.travel_pace || null,
        preferences: form.preferences || null,
      });
      setStatus(response.data.message);
      navigate(`/traveler/itineraries/${itineraryId}`);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  const handleDelete = async () => {
    setError(null);

    try {
      await api.delete(`/api/v1/traveler/itineraries/${itineraryId}`);
      navigate('/traveler/itineraries');
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  return (
    <DashboardShell eyebrow="Traveler Planner" title="Edit Itinerary">
      <div className="ty-page traveler-itinerary-edit-page" style={{ display: 'grid', gap: '1.5rem' }}>
        <section className="traveler-itineraries-hero">
          <div>
            <p className="traveler-itineraries-kicker">Trip Library</p>
            <h1>Edit itinerary</h1>
            <p>Refine locations, adjust times, and update trip details without rebuilding the whole plan from scratch.</p>
          </div>
          <Link className="traveler-itineraries-hero-cta" to={`/traveler/itineraries/${itineraryId}`}>
            Back to itinerary
          </Link>
        </section>

        <form className="ty-card traveler-itinerary-edit-form" onSubmit={handleSubmit} style={{ display: 'grid', gap: '1.25rem' }}>
          <div className="detail-grid">
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Itinerary title</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, title: event.target.value }))} required value={form.title} />
            </label>
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Travel pace</span>
              <select className="ty-input" onChange={(event) => setForm((current) => ({ ...current, travel_pace: event.target.value }))} value={form.travel_pace}>
                <option value="">Keep current</option>
                <option value="relaxed">Relaxed</option>
                <option value="balanced">Balanced</option>
                <option value="fast">Fast</option>
              </select>
            </label>
          </div>

          <section
            className="traveler-itinerary-edit-panel traveler-itinerary-edit-guide"
            style={{
              display: 'grid',
              gap: '0.5rem',
            }}
          >
            <div>
              <span style={{ fontSize: '0.875rem', fontWeight: 700, color: '#0f172a' }}>Quick edit guide</span>
              <p style={{ marginTop: '0.3rem', fontSize: '0.82rem', color: '#64748b' }}>
                Change the place, change the time, remove a stop, or add a new stop to any day. The trip scope below updates from the day-by-day stops you keep.
              </p>
            </div>
            <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.5rem' }}>
              <span style={{ padding: '0.38rem 0.65rem', borderRadius: '999px', background: '#e8f0ff', color: '#1d4ed8', fontSize: '0.78rem', fontWeight: 700 }}>
                {editableDays.reduce((total, day) => total + day.stops.length, 0)} stops
              </span>
              <span style={{ padding: '0.38rem 0.65rem', borderRadius: '999px', background: '#eef2ff', color: '#334155', fontSize: '0.78rem', fontWeight: 700 }}>
                {allSelectedDestinationIds.length} unique destinations
              </span>
            </div>
          </section>

          <section
            className="traveler-itinerary-edit-panel traveler-itinerary-edit-planner"
            style={{
              display: 'grid',
              gap: '0.9rem',
            }}
          >
            <div>
              <span style={{ fontSize: '0.875rem', fontWeight: 700, color: '#0f172a' }}>Day-by-day locations</span>
              <p style={{ marginTop: '0.35rem', fontSize: '0.8rem', color: '#64748b' }}>
                Each row is one stop. Pick a destination from the database, set its time, then save.
              </p>
            </div>

            <div className="traveler-day-tabs">
              {editableDays.map((day) => (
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

            {editableDays.map((day) =>
              activeDay === day.day_number ? (
                <div
                  key={day.id}
                  className="traveler-itinerary-edit-day-card"
                >
                  <div className="traveler-itinerary-edit-day-head">
                    <div>
                      <p style={{ margin: 0, fontSize: '0.95rem', fontWeight: 700, color: '#0f172a' }}>Day {day.day_number}</p>
                      <p style={{ margin: '0.25rem 0 0', fontSize: '0.82rem', color: '#64748b' }}>{day.title}</p>
                    </div>
                    <button className="ty-btn-secondary" onClick={() => addDayStop(day.id)} type="button">
                      Add location
                    </button>
                  </div>

                  <div
                    className="itinerary-stop-editor-head"
                    style={{
                      gap: '0.65rem',
                      padding: '0 0.1rem',
                      fontSize: '0.75rem',
                      fontWeight: 700,
                      color: '#64748b',
                    }}
                  >
                    <span className="traveler-itinerary-head-time">Time</span>
                    <span className="traveler-itinerary-head-stop">Stop</span>
                    <span className="traveler-itinerary-head-destination">Destination</span>
                    <span className="traveler-itinerary-head-area">Area</span>
                    <span className="traveler-itinerary-head-action">Action</span>
                  </div>

                  {day.stops.length > 0 ? (
                    day.stops.map((stop, stopIndex) => (
                      <div
                        key={`${day.id}-${stop.id || `new-${stopIndex}`}`}
                        className="itinerary-stop-editor-row"
                        style={{ gap: '0.65rem', alignItems: 'center' }}
                      >
                        <input
                          className="ty-input traveler-itinerary-time-input"
                          onChange={(event) => updateDayStop(day.id, stopIndex, { start_time: event.target.value })}
                          type="time"
                          value={stop.start_time}
                        />

                        <span className="traveler-itinerary-stop-order">Stop {stopIndex + 1}</span>

                        <div className="traveler-itinerary-stop-main">
                          <input
                            className="ty-input"
                            list={`day-${day.id}-destination-options`}
                            onChange={(event) => {
                              const match = scopedDestinationOptions.find((option) => destinationLabel(option).toLowerCase() === event.target.value.trim().toLowerCase());
                              updateDayStop(day.id, stopIndex, {
                                destination_id: match ? String(match.id) : '',
                                destination_label: event.target.value,
                              });
                            }}
                            placeholder="Search destination name"
                            style={{ minWidth: 0 }}
                            value={stop.destination_label}
                          />
                          <datalist id={`day-${day.id}-destination-options`}>
                            {scopedDestinationOptions.map((option) => (
                              <option key={option.id} value={destinationLabel(option)} />
                            ))}
                          </datalist>
                        </div>

                        <div className="traveler-itinerary-stop-area">
                          <p className="traveler-itinerary-stop-area-text">
                            {findDestination(stop.destination_id)?.city || 'Choose a destination'}
                            {findDestination(stop.destination_id)?.province ? `, ${findDestination(stop.destination_id)?.province}` : ''}
                          </p>
                        </div>

                        <div className="traveler-itinerary-stop-action">
                          <button
                            onClick={() => removeDayStop(day.id, stopIndex)}
                            className="traveler-itinerary-stop-remove"
                            type="button"
                          >
                            Remove
                          </button>
                        </div>
                      </div>
                    ))
                  ) : (
                    <p style={{ margin: 0, fontSize: '0.84rem', color: '#64748b' }}>No destination stops left for this day.</p>
                  )}
                </div>
              ) : null,
            )}
          </section>

          <label className="traveler-itinerary-edit-field">
            <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Target destination(s)</span>
            <input className="ty-input" list="edit_destination_scope_options" onChange={(event) => setForm((current) => ({ ...current, destination_scope: event.target.value }))} required value={form.destination_scope} />
            <datalist id="edit_destination_scope_options">
              {scopeOptions.map((option) => (
                <option key={option} value={option} />
              ))}
            </datalist>
            <p style={{ fontSize: '0.75rem', color: '#64748b' }}>Use comma-separated locations. Close typos are auto-corrected.</p>
          </label>

          <div className="traveler-itinerary-edit-meta-grid">
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Start date</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, trip_start_date: event.target.value }))} type="date" value={form.trip_start_date} />
            </label>
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>End date</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, trip_end_date: event.target.value }))} type="date" value={form.trip_end_date} />
            </label>
          </div>

          <div className="traveler-itinerary-edit-meta-grid">
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Budget minimum (PHP)</span>
              <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, budget_min: event.target.value }))} type="number" value={form.budget_min} />
            </label>
            <label className="traveler-itinerary-edit-field">
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Budget maximum (PHP)</span>
              <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, budget_max: event.target.value }))} type="number" value={form.budget_max} />
            </label>
          </div>

          <label className="traveler-itinerary-edit-field">
            <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Preferences / notes</span>
            <textarea className="ty-input" onChange={(event) => setForm((current) => ({ ...current, preferences: event.target.value }))} rows={4} value={form.preferences} />
          </label>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}

          <div className="traveler-itinerary-edit-actions" style={{ borderTop: '1px solid #e2e8f0', paddingTop: '1rem' }}>
            <button className="ty-btn-primary" disabled={isSaving} type="submit">
              {isSaving ? 'Saving…' : 'Save changes'}
            </button>
          </div>
        </form>

        <div className="ty-card traveler-itinerary-delete-card">
          <div className="traveler-itinerary-delete-copy">
            <p className="traveler-itinerary-delete-title">Delete itinerary</p>
            <p className="traveler-itinerary-delete-text">Remove this trip permanently if you no longer need it. This action cannot be undone.</p>
          </div>
          <button
            className="traveler-itinerary-delete-button"
            onClick={() => {
              if (window.confirm('Delete this itinerary? This cannot be undone.')) {
                void handleDelete();
              }
            }}
            type="button"
          >
            Delete itinerary
          </button>
        </div>
      </div>
    </DashboardShell>
  );
}
