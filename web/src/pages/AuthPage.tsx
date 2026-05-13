import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import type { AuthUser } from '../auth/AuthProvider';
import { useAuth } from '../auth/AuthProvider';
import { getDefaultPath } from '../lib/navigation';

function getPostAuthPath(user: Pick<AuthUser, 'role' | 'profile_completed'>, mode: 'login' | 'register') {
  if (mode === 'register' && user.role === 'traveler') {
    return '/traveler/questionnaire';
  }

  return getDefaultPath(user);
}

export function AuthPage({ mode }: { mode: 'login' | 'register' }) {
  const navigate = useNavigate();
  const { login, register, error, clearError } = useAuth();
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [role, setRole] = useState<'traveler' | 'travel_agency'>('traveler');
  const [showPassword, setShowPassword] = useState(false);
  const [showPasswordConfirmation, setShowPasswordConfirmation] = useState(false);
  const apiBaseUrl = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000';

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    clearError();
    setIsSubmitting(true);

    const form = new FormData(event.currentTarget);

    try {
      if (mode === 'login') {
        const user = await login({
          email: String(form.get('email') || ''),
          password: String(form.get('password') || ''),
        });

        navigate(getPostAuthPath(user, mode), { replace: true });
      } else {
        const firstName = String(form.get('first_name') || '').trim();
        const lastName = String(form.get('last_name') || '').trim();
        const user = await register({
          first_name: firstName,
          last_name: lastName,
          email: String(form.get('email') || ''),
          password: String(form.get('password') || ''),
          password_confirmation: String(form.get('password_confirmation') || ''),
          role,
          agency_name: role === 'travel_agency' ? String(form.get('agency_name') || '') : undefined,
        });

        navigate(getPostAuthPath(user, mode), { replace: true });
      }
    } catch {
      // Error state is already managed by AuthProvider.
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="ty-auth-layout">
      <div className={`auth-scene auth-scene-${mode}`}>
        <aside className="auth-promo">
          <div className="auth-promo-top">
            <div className="auth-badge">
              <img alt="TourlyYours logo" src="/images/brand/tourlyyours-logo.png" />
              <span>TourlyYours</span>
            </div>
          </div>

          <div className="auth-promo-content">
            <h1>Discover CALABARZON</h1>
            <p className="auth-promo-copy">
              AI-powered itineraries, community-driven destinations, and trusted travel agencies in one platform.
            </p>

            <div className="auth-stats">
              <article>
                <strong>500+</strong>
                <span>Destinations</span>
              </article>
              <article>
                <strong>12K+</strong>
                <span>Travelers</span>
              </article>
              <article>
                <strong>45</strong>
                <span>Agencies</span>
              </article>
            </div>
          </div>
        </aside>

        <main className="auth-panel-wrap">
          <section className={`auth-panel auth-panel-${mode}`}>
            <div className="auth-card-brand">
              <div className="auth-card-brand-mark">
                <img alt="TourlyYours logo" src="/images/brand/tourlyyours-logo.png" />
              </div>
              <span className="auth-card-brand-name">TourlyYours</span>
            </div>

            <div className="auth-heading">
              <h2>{mode === 'login' ? 'Welcome back' : 'Create your account'}</h2>
              <p>{mode === 'login' ? 'Sign in to continue your journey' : 'Join the CALABARZON travel community'}</p>
            </div>

            <form className={`auth-form auth-form-${mode}`} onSubmit={handleSubmit}>
              {mode === 'register' ? (
                <>
                  <div className="auth-role-picker">
                    <p className="auth-role-label">I am a</p>
                    <div className="auth-role-grid">
                      <label className={role === 'traveler' ? 'auth-role-card auth-role-card-active' : 'auth-role-card'}>
                        <input checked={role === 'traveler'} name="role" onChange={() => setRole('traveler')} type="radio" value="traveler" />
                        <span className="auth-role-check" aria-hidden="true">
                          <svg viewBox="0 0 20 20" fill="currentColor">
                            <path d="M16.704 5.29a1 1 0 0 1 .006 1.414l-8 8a1 1 0 0 1-1.42-.003l-4-4a1 1 0 0 1 1.414-1.414l3.293 3.293 7.297-7.296a1 1 0 0 1 1.41.006Z" />
                          </svg>
                        </span>
                        <span className="auth-role-icon" aria-hidden="true">
                          <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3.2" />
                            <path d="M5 19c1.8-3.1 4.2-4.6 7-4.6s5.2 1.5 7 4.6" />
                          </svg>
                        </span>
                        <span className="auth-role-body">
                          <span className="auth-role-title">Traveler</span>
                          <span className="auth-role-copy">Plan trips &amp; explore</span>
                        </span>
                      </label>

                      <label className={role === 'travel_agency' ? 'auth-role-card auth-role-card-active' : 'auth-role-card'}>
                        <input checked={role === 'travel_agency'} name="role" onChange={() => setRole('travel_agency')} type="radio" value="travel_agency" />
                        <span className="auth-role-check" aria-hidden="true">
                          <svg viewBox="0 0 20 20" fill="currentColor">
                            <path d="M16.704 5.29a1 1 0 0 1 .006 1.414l-8 8a1 1 0 0 1-1.42-.003l-4-4a1 1 0 0 1 1.414-1.414l3.293 3.293 7.297-7.296a1 1 0 0 1 1.41.006Z" />
                          </svg>
                        </span>
                        <span className="auth-role-icon" aria-hidden="true">
                          <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                            <rect x="3" y="7" width="18" height="13" rx="2" />
                            <path d="M8 7V5h8v2M7 12h10" />
                          </svg>
                        </span>
                        <span className="auth-role-body">
                          <span className="auth-role-title">Travel Agency</span>
                          <span className="auth-role-copy">Manage tours &amp; packages</span>
                        </span>
                      </label>
                    </div>
                  </div>

                  <label>
                    <span>First Name</span>
                    <input name="first_name" placeholder="Juan" required type="text" />
                  </label>

                  <label>
                    <span>Last Name</span>
                    <input name="last_name" placeholder="Dela Cruz" required type="text" />
                  </label>

                  <label>
                    <span>Email</span>
                    <input name="email" placeholder="you@example.com" required type="email" />
                  </label>

                  {role === 'travel_agency' ? (
                    <label>
                      <span>Agency Name</span>
                      <input name="agency_name" placeholder="TourlyYours Travel Services" required type="text" />
                    </label>
                  ) : null}

                  <label>
                    <span>Password</span>
                    <div className="auth-password-wrap">
                      <input name="password" placeholder="Create a password" required type={showPassword ? 'text' : 'password'} />
                      <button
                        aria-label={showPassword ? 'Hide password' : 'Show password'}
                        className="auth-password-toggle"
                        onClick={() => setShowPassword((value) => !value)}
                        type="button"
                      >
                        {showPassword ? (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M3 3l18 18" />
                            <path d="M10.6 10.7a3 3 0 0 0 4.1 4.1" />
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5.2 0 9 4.2 10 7-0.4 1.1-1.3 2.7-2.8 4.1" />
                            <path d="M6.2 6.3C4.4 7.5 3.3 9.3 2 12c1 2.8 4.8 7 10 7 1.7 0 3.2-0.4 4.6-1.1" />
                          </svg>
                        ) : (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                          </svg>
                        )}
                      </button>
                    </div>
                  </label>

                  <label>
                    <span>Confirm Password</span>
                    <div className="auth-password-wrap">
                      <input name="password_confirmation" placeholder="Repeat your password" required type={showPasswordConfirmation ? 'text' : 'password'} />
                      <button
                        aria-label={showPasswordConfirmation ? 'Hide password confirmation' : 'Show password confirmation'}
                        className="auth-password-toggle"
                        onClick={() => setShowPasswordConfirmation((value) => !value)}
                        type="button"
                      >
                        {showPasswordConfirmation ? (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M3 3l18 18" />
                            <path d="M10.6 10.7a3 3 0 0 0 4.1 4.1" />
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5.2 0 9 4.2 10 7-0.4 1.1-1.3 2.7-2.8 4.1" />
                            <path d="M6.2 6.3C4.4 7.5 3.3 9.3 2 12c1 2.8 4.8 7 10 7 1.7 0 3.2-0.4 4.6-1.1" />
                          </svg>
                        ) : (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                          </svg>
                        )}
                      </button>
                    </div>
                  </label>
                </>
              ) : null}

              {mode === 'login' ? (
                <>
                  <label>
                    <span>Email</span>
                    <input name="email" placeholder="you@example.com" required type="email" />
                  </label>

                  <label>
                    <span>Password</span>
                    <div className="auth-password-wrap">
                      <input
                        name="password"
                        placeholder="Enter your password"
                        required
                        type={showPassword ? 'text' : 'password'}
                      />
                      <button
                        aria-label={showPassword ? 'Hide password' : 'Show password'}
                        className="auth-password-toggle"
                        onClick={() => setShowPassword((value) => !value)}
                        type="button"
                      >
                        {showPassword ? (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M3 3l18 18" />
                            <path d="M10.6 10.7a3 3 0 0 0 4.1 4.1" />
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5.2 0 9 4.2 10 7-0.4 1.1-1.3 2.7-2.8 4.1" />
                            <path d="M6.2 6.3C4.4 7.5 3.3 9.3 2 12c1 2.8 4.8 7 10 7 1.7 0 3.2-0.4 4.6-1.1" />
                          </svg>
                        ) : (
                          <svg aria-hidden="true" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.8" viewBox="0 0 24 24">
                            <path d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                          </svg>
                        )}
                      </button>
                    </div>
                  </label>
                </>
              ) : null}

              {mode === 'login' ? (
                <div className="auth-actions">
                  <label className="auth-checkbox">
                    <input name="remember" type="checkbox" />
                    <span>Remember me</span>
                  </label>
                  <a href={`${apiBaseUrl}/forgot-password`} rel="noreferrer" target="_blank">
                    Forgot your password?
                  </a>
                </div>
              ) : null}

              {error ? <p className="form-error">{error}</p> : null}

              <button className={mode === 'login' ? 'primary-button auth-submit-login' : 'primary-button auth-submit-register'} disabled={isSubmitting} type="submit">
                {isSubmitting ? 'Submitting…' : mode === 'login' ? 'Sign in' : 'Create account'}
              </button>
            </form>

            <p className="auth-switch">
              {mode === 'login' ? "Don't have an account?" : 'Already registered?'}{' '}
              <Link to={mode === 'login' ? '/register' : '/login'}>
                {mode === 'login' ? 'Create account' : 'Sign in'}
              </Link>
            </p>
          </section>
        </main>
      </div>
    </div>
  );
}
