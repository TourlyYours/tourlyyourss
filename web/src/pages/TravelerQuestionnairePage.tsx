import { useEffect, useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../auth/AuthProvider';
import { DashboardShell } from '../components/DashboardShell';
import { api, normalizeApiError } from '../lib/api';

interface QuestionnaireOption {
  value: string;
  label: string;
}

interface QuestionnaireResponse {
  profile: {
    questionnaire_answers?: {
      travel_style?: string;
      interests?: string[];
    };
  } | null;
  travel_styles: QuestionnaireOption[];
  interests: QuestionnaireOption[];
}

interface QuestionnaireUpdateResponse {
  message: string;
  profile: QuestionnaireResponse['profile'];
  user: Parameters<ReturnType<typeof useAuth>['syncUser']>[0];
}

export function TravelerQuestionnairePage() {
  const location = useLocation();
  const navigate = useNavigate();
  const { syncUser } = useAuth();
  const [travelStyle, setTravelStyle] = useState('balanced_mix');
  const [selectedInterests, setSelectedInterests] = useState<string[]>([]);
  const [options, setOptions] = useState<QuestionnaireResponse | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);
  const [isLoading, setIsLoading] = useState(true);
  const isRetakeMode = new URLSearchParams(location.search).get('mode') === 'retake';

  const loadQuestionnaire = () => {
    setIsLoading(true);
    setError(null);

    void api
      .get<QuestionnaireResponse>('/api/v1/traveler/questionnaire')
      .then((response) => {
        setOptions(response.data);
        setTravelStyle(response.data.profile?.questionnaire_answers?.travel_style || 'balanced_mix');
        setSelectedInterests(response.data.profile?.questionnaire_answers?.interests || []);
      })
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  };

  useEffect(() => {
    loadQuestionnaire();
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
      navigate(isRetakeMode ? '/profile' : '/traveler/dashboard', { replace: true });
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  return (
    <DashboardShell eyebrow={isRetakeMode ? 'Traveler Profile' : 'Traveler Onboarding'} title={isRetakeMode ? 'Retake Questionnaire' : 'Traveler Questionnaire'}>
      <div className="dashboard-stack">
        <section className="panel-row">
          <div>
            <h1 className="panel-title" style={{ fontSize: '2rem' }}>{isRetakeMode ? 'Retake Questionnaire' : 'Traveler Questionnaire'}</h1>
            <p className="panel-copy" style={{ marginTop: '0.35rem' }}>
              {isRetakeMode
                ? 'Update your travel style and interests so itinerary generation and agency matching stay aligned with your latest preferences.'
                : 'Complete your travel style and interests so itinerary generation and agency matching stay relevant.'}
            </p>
          </div>
          <span className="setup-badge">{isRetakeMode ? 'Profile preference update' : '2-step profile setup'}</span>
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

            {isLoading ? (
              <p className="panel-copy">Loading your questionnaire options…</p>
            ) : (
              <div className="questionnaire-options">
                {(options?.travel_styles || []).map((style) => (
                  <label className="questionnaire-option" key={style.value}>
                    <input checked={travelStyle === style.value} name="travel_style" onChange={() => setTravelStyle(style.value)} type="radio" />
                    <span style={{ fontWeight: 500, color: '#0f172a' }}>{style.label}</span>
                  </label>
                ))}
              </div>
            )}
          </section>

          <section className="questionnaire-card">
            <div>
              <p className="panel-eyebrow" style={{ color: '#155dfc' }}>Step 2 of 2</p>
              <h2 style={{ marginTop: '0.35rem', fontSize: '1.25rem' }}>Travel interests</h2>
              <p className="panel-copy" style={{ marginTop: '0.25rem' }}>
                Select one or more interests used for itinerary personalization and agency matching.
              </p>
            </div>

            {isLoading ? (
              <p className="panel-copy">Loading your interest choices…</p>
            ) : (
              <div className="questionnaire-options">
                {(options?.interests || []).map((interest) => (
                  <label className="questionnaire-option" key={interest.value}>
                    <input checked={selectedInterests.includes(interest.value)} onChange={() => toggleInterest(interest.value)} type="checkbox" />
                    <span style={{ fontWeight: 500, color: '#0f172a' }}>{interest.label}</span>
                  </label>
                ))}
              </div>
            )}
          </section>

          {status ? <p className="form-success">{status}</p> : null}
          {error ? <p className="form-error">{error}</p> : null}
          {error ? (
            <div className="button-row">
              <button className="ty-btn-secondary" onClick={loadQuestionnaire} type="button">
                Retry loading
              </button>
            </div>
          ) : null}

          <div className="button-row" style={{ justifyContent: 'flex-end' }}>
            <Link className="ty-btn-secondary" to={isRetakeMode ? '/profile' : '/traveler/dashboard'}>
              Cancel
            </Link>
            <button className="ty-btn-primary" disabled={isSaving || isLoading || !options} type="submit">
              {isSaving ? 'Saving…' : isRetakeMode ? 'Save Preferences' : 'Continue to Dashboard'}
            </button>
          </div>
        </form>
      </div>
    </DashboardShell>
  );
}
