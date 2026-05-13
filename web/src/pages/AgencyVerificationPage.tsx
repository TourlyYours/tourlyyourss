import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api, normalizeApiError } from '../lib/api';

interface VerificationResponse {
  agency: {
    description: string | null;
    province: string | null;
    business_address: string | null;
    contact_link: string | null;
    instagram_url: string | null;
    verification_status: string;
    verification_submitted_at?: string | null;
    updated_at?: string | null;
  };
  state: 'approved' | 'verifying' | 'registration_required';
  has_submission: boolean;
  business_license_url: string | null;
}

function formatSubmittedAt(value?: string | null) {
  if (!value) {
    return 'Recently submitted';
  }

  return new Date(value).toLocaleDateString(undefined, {
    month: 'short',
    day: '2-digit',
    year: 'numeric',
  });
}

export function AgencyVerificationPage() {
  const [data, setData] = useState<VerificationResponse | null>(null);
  const [form, setForm] = useState({
    description: '',
    province: '',
    business_address: '',
    contact_1: '',
    contact_2: '',
  });
  const [licenseFile, setLicenseFile] = useState<File | null>(null);
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isSaving, setIsSaving] = useState(false);

  const load = async () => {
    const response = await api.get<VerificationResponse>('/api/v1/agency/verification');
    setData(response.data);
    setForm({
      description: response.data.agency.description || '',
      province: response.data.agency.province || '',
      business_address: response.data.agency.business_address || '',
      contact_1: response.data.agency.contact_link || '',
      contact_2: response.data.agency.instagram_url || '',
    });
  };

  useEffect(() => {
    void load().catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setIsSaving(true);
    setStatus(null);
    setError(null);

    try {
      const payload = new FormData();
      payload.append('description', form.description);
      payload.append('province', form.province);
      payload.append('business_address', form.business_address);
      payload.append('contact_1', form.contact_1);
      payload.append('contact_2', form.contact_2);
      if (licenseFile) {
        payload.append('business_license', licenseFile);
      }

      const response = await api.post('/api/v1/agency/verification', payload);
      setStatus((response.data as { message: string }).message);
      await load();
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    } finally {
      setIsSaving(false);
    }
  };

  if (!data) {
    return (
      <div className="standalone-card-wrap">
        {error ? (
          <div className="standalone-card">{error}</div>
        ) : (
          <div className="standalone-card agency-verification-loading">
            <div className="ty-skeleton" style={{ height: '120px', borderRadius: '1.4rem' }} />
            <div className="ty-skeleton" style={{ height: '84px', borderRadius: '1.1rem' }} />
            <div className="ty-skeleton" style={{ height: '360px', borderRadius: '1.4rem' }} />
          </div>
        )}
      </div>
    );
  }

  if (data.state === 'verifying' || data.state === 'approved') {
    const approved = data.state === 'approved';
    const submittedAt = formatSubmittedAt(data.agency.verification_submitted_at || data.agency.updated_at);

    return (
      <div className="standalone-card-wrap">
        <div className="standalone-card agency-standalone-card">
          <div className="agency-standalone-head">
            <div className="standalone-brand">
              <img alt="TourlyYours logo" src="/images/brand/tourlyyours-logo.png" />
              <span>TourlyYours</span>
            </div>
            <div className="standalone-status-icon">🕒</div>
            <h1 className="agency-standalone-title">{approved ? 'Agency Verified' : 'Verification Pending'}</h1>
            <p className="agency-standalone-copy">
              {approved ? 'Your agency is approved and can publish packages' : 'Your agency application is being reviewed'}
            </p>
          </div>

          <div className="what-next-box">
            <p className="agency-next-title">ⓘ What happens next?</p>
            <ul>
              <li>Our team will review your submitted documents</li>
              <li>We&apos;ll verify your business credentials</li>
              <li>You&apos;ll receive an email within 2-3 business days</li>
              <li>Once approved, you can create tour packages</li>
            </ul>
          </div>

          <div className="agency-verify-list">
            <div className="verify-row">
              <div>
                <p className="agency-verify-label">Business License</p>
                <p className="agency-verify-meta">Submitted {submittedAt}</p>
              </div>
              <span className="match-badge">{approved ? 'Verified' : 'Under Review'}</span>
            </div>
            <div className="verify-row">
              <div>
                <p className="agency-verify-label">Contact Information</p>
                <p className="agency-verify-meta">Submitted {submittedAt}</p>
              </div>
              <span className="match-badge">{approved ? 'Verified' : 'Under Review'}</span>
            </div>
          </div>

          <div className="agency-standalone-actions">
            {approved ? (
              <Link className="ty-btn-primary" to="/agency/dashboard">
                Go to Dashboard
              </Link>
            ) : (
              <Link className="ty-btn-secondary" to="/login">
                Back to Login
              </Link>
            )}
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="standalone-card-wrap">
      <div className="standalone-card agency-standalone-card">
        <div className="agency-standalone-head">
          <div className="standalone-brand">
            <img alt="TourlyYours logo" src="/images/brand/tourlyyours-logo.png" />
            <span>TourlyYours</span>
          </div>
          <h1 className="agency-registration-title">Agency Registration</h1>
          <p className="agency-standalone-copy">Submit your documents for verification</p>
        </div>

        {status ? <p className="form-success">{status}</p> : null}
        {error ? <p className="form-error">{error}</p> : null}

        <form className="agency-registration-form" onSubmit={handleSubmit}>
          <label>
            <span>Business License</span>
            <input accept=".pdf,.jpg,.jpeg,.png" className="ty-input" onChange={(event) => setLicenseFile(event.target.files?.[0] || null)} type="file" />
            <small>PDF, JPG, PNG up to 10MB</small>
          </label>
          <label>
            <span>Agency Description</span>
            <textarea className="ty-input" onChange={(event) => setForm((current) => ({ ...current, description: event.target.value }))} placeholder="Describe your agency and services..." rows={4} value={form.description} />
          </label>
          <label>
            <span>Location</span>
            <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, province: event.target.value }))} placeholder="e.g. Batangas City, Batangas" required value={form.province} />
          </label>
          <label>
            <span>Business Address</span>
            <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, business_address: event.target.value }))} placeholder="Complete business address" value={form.business_address} />
          </label>
          <label>
            <span>Contact Numbers / Links</span>
            <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, contact_1: event.target.value }))} placeholder="e.g. facebook.com/agency or +63 9XX XXX XXXX" required value={form.contact_1} />
          </label>
          <label>
            <span>Secondary link/number</span>
            <input className="ty-input" onChange={(event) => setForm((current) => ({ ...current, contact_2: event.target.value }))} placeholder="Optional secondary link/number" value={form.contact_2} />
          </label>
          <button className="ty-btn-primary" disabled={isSaving} type="submit">
            {isSaving ? 'Submitting...' : 'Submit for Verification'}
          </button>
        </form>

        <Link className="ty-btn-secondary agency-registration-back" to="/login">
          Back to Login
        </Link>
      </div>
    </div>
  );
}
