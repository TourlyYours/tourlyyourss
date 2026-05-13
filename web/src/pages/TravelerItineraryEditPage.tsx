import { useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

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
}

interface DetailResponse {
  itinerary: ItineraryDetail;
}

interface FormMetaResponse {
  scope_options: string[];
}

export function TravelerItineraryEditPage() {
  const navigate = useNavigate();
  const { itineraryId } = useParams();
  const [scopeOptions, setScopeOptions] = useState<string[]>([]);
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
        setScopeOptions(metaResponse.data.scope_options);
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

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const response = await api.put<{ message: string }>(`/api/v1/traveler/itineraries/${itineraryId}`, {
        title: form.title,
        destination_scope: form.destination_scope,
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
      <div className="ty-page" style={{ display: 'grid', gap: '1.5rem' }}>
        <div className="ty-card" style={{ display: 'flex', flexWrap: 'wrap', alignItems: 'flex-start', justifyContent: 'space-between', gap: '1rem' }}>
          <div>
            <h1 className="ty-page-title">Edit Itinerary</h1>
            <p className="ty-page-subtitle">Update trip details and destination scope for better recommendations.</p>
          </div>
          <Link className="ty-btn-secondary" to={`/traveler/itineraries/${itineraryId}`}>
            Back to itinerary
          </Link>
        </div>

        <form className="ty-card" onSubmit={handleSubmit} style={{ display: 'grid', gap: '1.25rem' }}>
          <div className="detail-grid">
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Itinerary title</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, title: event.target.value }))} required value={form.title} />
            </label>
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Travel pace</span>
              <select className="ty-input" onChange={(event) => setForm((current) => ({ ...current, travel_pace: event.target.value }))} value={form.travel_pace}>
                <option value="">Keep current</option>
                <option value="relaxed">Relaxed</option>
                <option value="balanced">Balanced</option>
                <option value="fast">Fast</option>
              </select>
            </label>
          </div>

          <label style={{ display: 'grid', gap: '0.5rem' }}>
            <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Target destination(s)</span>
            <input className="ty-input" list="edit_destination_scope_options" onChange={(event) => setForm((current) => ({ ...current, destination_scope: event.target.value }))} required value={form.destination_scope} />
            <datalist id="edit_destination_scope_options">
              {scopeOptions.map((option) => (
                <option key={option} value={option} />
              ))}
            </datalist>
            <p style={{ fontSize: '0.75rem', color: '#64748b' }}>Use comma-separated locations. Close typos are auto-corrected.</p>
          </label>

          <div className="detail-grid">
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Start date</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, trip_start_date: event.target.value }))} type="date" value={form.trip_start_date} />
            </label>
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>End date</span>
              <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, trip_end_date: event.target.value }))} type="date" value={form.trip_end_date} />
            </label>
          </div>

          <div className="detail-grid">
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Budget minimum (PHP)</span>
              <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, budget_min: event.target.value }))} type="number" value={form.budget_min} />
            </label>
            <label style={{ display: 'grid', gap: '0.5rem' }}>
              <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Budget maximum (PHP)</span>
              <input className="ty-input" min="0" onChange={(event) => setForm((current) => ({ ...current, budget_max: event.target.value }))} type="number" value={form.budget_max} />
            </label>
          </div>

          <label style={{ display: 'grid', gap: '0.5rem' }}>
            <span style={{ fontSize: '0.875rem', fontWeight: 600, color: '#334155' }}>Preferences / notes</span>
            <textarea className="ty-input" onChange={(event) => setForm((current) => ({ ...current, preferences: event.target.value }))} rows={4} value={form.preferences} />
          </label>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}

          <div style={{ borderTop: '1px solid #e2e8f0', paddingTop: '1rem' }}>
            <button className="ty-btn-primary" disabled={isSaving} type="submit">
              {isSaving ? 'Saving…' : 'Save changes'}
            </button>
          </div>
        </form>

        <div className="ty-card">
          <button
            className="ty-btn-secondary"
            onClick={() => {
              if (window.confirm('Delete this itinerary? This cannot be undone.')) {
                void handleDelete();
              }
            }}
            style={{ borderColor: 'rgba(21,93,252,0.3)', color: '#155dfc' }}
            type="button"
          >
            Delete itinerary
          </button>
        </div>
      </div>
    </DashboardShell>
  );
}
