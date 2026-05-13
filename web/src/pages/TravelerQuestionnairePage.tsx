import { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../auth/AuthProvider';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface QuestionnaireResponse {
  profile: {
    questionnaire_answers?: {
      travel_style?: string;
      interests?: string[];
    };
  } | null;
  travel_styles: string[];
  interests: string[];
}

interface QuestionnaireUpdateResponse {
  message: string;
  profile: QuestionnaireResponse['profile'];
  user: Parameters<ReturnType<typeof useAuth>['syncUser']>[0];
}

const interestLabels: Record<string, string> = {
  beaches_islands: 'Beaches & Islands',
  mountain_hiking: 'Mountains & Hiking',
  culture_heritage: 'Culture & Heritage',
  food_dining: 'Food & Dining',
  relaxation_spa: 'Relaxation & Spa',
  eco_nature: 'Eco & Nature',
};

const travelStyleLabels: Record<string, string> = {
  luxury_comfort: 'Luxury & Comfort',
  budget_friendly: 'Budget-Friendly',
  balanced_mix: 'Balanced Mix',
  adventurous: 'Adventurous',
};

export function TravelerQuestionnairePage() {
  const navigate = useNavigate();
  const { syncUser } = useAuth();
  const [travelStyle, setTravelStyle] = useState('balanced_mix');
  const [selectedInterests, setSelectedInterests] = useState<string[]>([]);
  const [options, setOptions] = useState<QuestionnaireResponse | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);

  useEffect(() => {
    void api
      .get<QuestionnaireResponse>('/api/v1/traveler/questionnaire')
      .then((response) => {
        setOptions(response.data);
        setTravelStyle(response.data.profile?.questionnaire_answers?.travel_style || 'balanced_mix');
        setSelectedInterests(response.data.profile?.questionnaire_answers?.interests || []);
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  const toggleInterest = (interest: string) => {
    setSelectedInterests((current) =>
      current.includes(interest)
        ? current.filter((item) => item !== interest)
        : [...current, interest],
    );
  };

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const response = await api.put<QuestionnaireUpdateResponse>('/api/v1/traveler/questionnaire', {
        travel_style: travelStyle,
        interests: selectedInterests,
      });

      syncUser(response.data.user);
      setStatus(response.data.message);
      navigate('/traveler/dashboard', { replace: true });
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <DashboardShell eyebrow="Traveler Onboarding" title="Traveler Questionnaire">
      <div className="dashboard-stack">
        <section className="panel-row">
          <div>
            <h1 className="panel-title" style={{ fontSize: '2rem' }}>Traveler Questionnaire</h1>
            <p className="panel-copy" style={{ marginTop: '0.35rem' }}>
              Complete your travel style and interests so itinerary generation and agency matching stay relevant.
            </p>
          </div>
          <span className="setup-badge">2-step profile setup</span>
        </section>

        <form className="dashboard-stack" onSubmit={handleSubmit}>
          <section className="questionnaire-card">
            <div>
              <p className="panel-eyebrow" style={{ color: '#155dfc' }}>Step 1 of 2</p>
              <h2 style={{ marginTop: '0.35rem', fontSize: '1.25rem' }}>Travel style</h2>
              <p className="panel-copy" style={{ marginTop: '0.25rem' }}>
                Choose the style that best describes how you usually plan trips.
              </p>
            </div>

            <div className="questionnaire-options">
              {(options?.travel_styles || []).map((style) => (
                <label className="questionnaire-option" key={style}>
                  <input checked={travelStyle === style} name="travel_style" onChange={() => setTravelStyle(style)} type="radio" />
                  <span style={{ fontWeight: 500, color: '#0f172a' }}>{travelStyleLabels[style] || style}</span>
                </label>
              ))}
            </div>
          </section>

          <section className="questionnaire-card">
            <div>
              <p className="panel-eyebrow" style={{ color: '#155dfc' }}>Step 2 of 2</p>
              <h2 style={{ marginTop: '0.35rem', fontSize: '1.25rem' }}>Travel interests</h2>
              <p className="panel-copy" style={{ marginTop: '0.25rem' }}>
                Select one or more interests used for itinerary personalization and agency matching.
              </p>
            </div>

            <div className="questionnaire-options">
              {(options?.interests || []).map((interest) => (
                <label className="questionnaire-option" key={interest}>
                  <input checked={selectedInterests.includes(interest)} onChange={() => toggleInterest(interest)} type="checkbox" />
                  <span style={{ fontWeight: 500, color: '#0f172a' }}>{interestLabels[interest] || interest}</span>
                </label>
              ))}
            </div>
          </section>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}

          <div className="button-row" style={{ justifyContent: 'flex-end' }}>
            <Link className="ty-btn-secondary" to="/traveler/dashboard">
              Cancel
            </Link>
            <button className="ty-btn-primary" disabled={isSaving} type="submit">
              {isSaving ? 'Saving…' : 'Continue to Dashboard'}
            </button>
          </div>
        </form>
      </div>
    </DashboardShell>
  );
}
