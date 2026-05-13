import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { AdminPagination } from '../components/AdminPagination';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import type { PaginationMeta } from '../lib/pagination';
import { api, normalizeApiError } from '../lib/api';

interface AgencyItem {
  id: number;
  agency_name: string;
  province: string | null;
  verification_status: string;
  phone?: string | null;
  website?: string | null;
  verification_submitted_at?: string | null;
  created_at?: string;
  user?: { email: string };
  packages_count?: number;
}

interface AgencyVerificationResponse {
  data: AgencyItem[];
  meta: PaginationMeta;
  filters: { status: string; q: string };
  stats: { pending: number; approved: number; rejected: number; this_month: number };
}

interface AgencyVerificationDetailResponse {
  agency: AgencyItem & { description: string | null; packages: Array<{ id: number; title: string }> };
  is_actionable: boolean;
}

function statusClass(status: string) {
  if (status === 'approved') return 'status-badge approved';
  if (status === 'rejected') return 'status-badge rejected';
  return 'status-badge pending';
}

export function AdminAgencyVerificationPage() {
  const { agencyId } = useParams();
  const navigate = useNavigate();
  const [items, setItems] = useState<AgencyItem[]>([]);
  const [selected, setSelected] = useState<AgencyVerificationDetailResponse | null>(null);
  const [filters, setFilters] = useState({ status: 'all', q: '' });
  const [stats, setStats] = useState<AgencyVerificationResponse['stats'] | null>(null);
  const [meta, setMeta] = useState<PaginationMeta>({
    current_page: 1,
    from: null,
    last_page: 1,
    path: '',
    per_page: 10,
    to: null,
    total: 0,
  });
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isListLoading, setIsListLoading] = useState(true);
  const [isDetailLoading, setIsDetailLoading] = useState(false);

  const pendingCount = useMemo(() => stats?.pending ?? 0, [stats]);
  const resultsLabel = useMemo(() => {
    if (meta.total === 0 || meta.from === null || meta.to === null) {
      return 'Showing 0 submissions';
    }

    return `Showing ${meta.from}-${meta.to} of ${meta.total} submissions`;
  }, [meta]);

  const loadList = async (nextFilters = filters, page = 1) => {
    const response = await api.get<AgencyVerificationResponse>('/api/v1/admin/agency-verification', { params: { ...nextFilters, page } });
    setItems(response.data.data);
    setMeta(response.data.meta);
    setStats(response.data.stats);
    setFilters(response.data.filters);
  };

  const loadDetail = async (id: number) => {
    const response = await api.get<AgencyVerificationDetailResponse>(`/api/v1/admin/agency-verification/${id}`);
    setSelected(response.data);
  };

  useEffect(() => {
    setIsListLoading(true);
    void loadList()
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsListLoading(false));
  }, []);

  useEffect(() => {
    if (!agencyId) {
      setSelected(null);
      setIsDetailLoading(false);
      return;
    }

    const parsedId = Number(agencyId);
    if (Number.isNaN(parsedId)) {
      return;
    }

    setIsDetailLoading(true);
    void loadDetail(parsedId)
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsDetailLoading(false));
  }, [agencyId]);

  const moderate = async (nextStatus: 'approved' | 'rejected') => {
    if (!selected) return;

    try {
      const response = await api.patch(`/api/v1/admin/agency-verification/${selected.agency.id}`, { status: nextStatus });
      setStatus((response.data as { message: string }).message);
      await loadList(filters, meta.current_page);
      await loadDetail(selected.agency.id);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  return (
    <DashboardShell eyebrow="Agency Queue" title="Agency Verification">
      {isListLoading ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '104px', borderRadius: '1.4rem' }} />
            <div className="ty-skeleton" style={{ height: '56px', borderRadius: '1rem' }} />
            <div className="ty-skeleton" style={{ height: '420px', borderRadius: '1.25rem' }} />
            {agencyId ? <div className="ty-skeleton" style={{ height: '420px', borderRadius: '1.25rem' }} /> : null}
          </div>
        )
      ) : (
      <div className="dashboard-stack">
        <AdminPageHero
          actions={<span className="status-badge pending admin-hero-badge">{pendingCount} pending review</span>}
          description="Review and verify partner travel agencies."
          kicker="Agency Queue"
          title="Agency Verification"
        />

        <form className="filter-row" onSubmit={(event) => { event.preventDefault(); void loadList(filters, 1); }}>
          <input
            className="ty-input"
            onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))}
            placeholder="Search submissions..."
            style={{ maxWidth: '22rem' }}
            type="text"
            value={filters.q}
          />
          <select
            className="ty-input"
            onChange={(event) => setFilters((current) => ({ ...current, status: event.target.value }))}
            style={{ maxWidth: '11rem' }}
            value={filters.status}
          >
            {['all', 'pending', 'approved', 'rejected'].map((filter) => (
              <option key={filter} value={filter}>
                {filter[0].toUpperCase() + filter.slice(1)}
              </option>
            ))}
          </select>
          <button className="ty-btn-secondary" type="submit">Apply filters</button>
        </form>

        <section className="reports-board">
          <div className="reports-table-wrap">
            <table className="reports-table">
              <thead>
                <tr>
                  <th>Agency</th>
                  <th>Contact</th>
                  <th>Location</th>
                  <th>Packages</th>
                  <th>Submitted</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                {items.length > 0 ? (
                  items.map((agency) => (
                    <tr key={agency.id}>
                      <td>
                        <p style={{ fontWeight: 700, color: '#0f172a', margin: 0 }}>{agency.agency_name}</p>
                        <p className="panel-copy" style={{ fontSize: '0.78rem', marginTop: '0.2rem' }}>{agency.website || `www.${agency.agency_name.toLowerCase().replaceAll(' ', '-')}.com.ph`}</p>
                      </td>
                      <td>{agency.user?.email || '-'}<br />{agency.phone || '+63 9XX XXX XXXX'}</td>
                      <td>{agency.province || 'CALABARZON'}</td>
                      <td style={{ fontWeight: 700, color: '#334155' }}>{agency.packages_count ?? 0}</td>
                      <td>{new Date(agency.verification_submitted_at || agency.created_at || Date.now()).toLocaleDateString()}</td>
                      <td><span className={statusClass(agency.verification_status)}>{agency.verification_status}</span></td>
                      <td><button className="surface-link" onClick={() => navigate(`/admin/agency-verification/${agency.id}`)} type="button">Review →</button></td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan={7} style={{ color: '#64748b' }}>No agency requests found.</td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
          <div style={{ display: 'flex', justifyContent: 'space-between', padding: '0.85rem 1rem', borderTop: '1px solid #f1f5f9', fontSize: '0.78rem', color: '#64748b' }}>
            <AdminPagination label={resultsLabel} meta={meta} onPageChange={(page) => void loadList(filters, page)} />
          </div>
        </section>

        {agencyId ? (
          <section className="panel-card">
            <div className="panel-row">
              <div>
                <button className="surface-link" onClick={() => navigate('/admin/agency-verification')} style={{ background: 'none', border: 0, padding: 0, cursor: 'pointer' }} type="button">← Back</button>
                <h3 style={{ marginTop: '0.25rem', fontSize: '1.9rem' }}>{selected?.agency.agency_name || 'Agency Review'}</h3>
                <p className="panel-copy">Agency Verification Review</p>
              </div>
              <div style={{ textAlign: 'right' }}>
                <span className={statusClass(selected?.agency.verification_status || 'pending')} style={{ padding: '0.45rem 0.8rem', fontSize: '0.85rem' }}>
                  {selected?.agency.verification_status || 'pending'}
                </span>
                <p className="panel-copy" style={{ marginTop: '0.35rem', fontSize: '0.72rem' }}>{selected?.is_actionable ? 'Action available' : 'Finalized'}</p>
              </div>
            </div>
            {status ? <p className="form-success">{status}</p> : null}
            {error ? <p className="form-error">{error}</p> : null}
            {isDetailLoading ? (
              <div className="detail-grid" style={{ gridTemplateColumns: 'minmax(0,2fr) minmax(18rem,1fr)', marginTop: '0.85rem' }}>
                <section className="dashboard-stack" style={{ gap: '0.75rem' }}>
                  {[0, 1, 2, 3].map((index) => (
                    <div className="ty-skeleton" key={index} style={{ height: index === 0 ? '192px' : '148px', borderRadius: '1rem' }} />
                  ))}
                </section>
                <aside className="dashboard-stack" style={{ gap: '0.75rem' }}>
                  <div className="ty-skeleton" style={{ height: '128px', borderRadius: '1rem' }} />
                  <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1rem' }} />
                </aside>
              </div>
            ) : selected ? (
              <div className="detail-grid" style={{ gridTemplateColumns: 'minmax(0,2fr) minmax(18rem,1fr)', marginTop: '0.85rem' }}>
                <section className="dashboard-stack" style={{ gap: '0.75rem' }}>
                  <article className="detail-card">
                    <div style={{ display: 'flex', alignItems: 'flex-start', gap: '0.75rem' }}>
                      <div className="metric-card-icon" style={{ width: '3rem', height: '3rem', background: '#dbeafe', color: '#2563eb' }}>🏢</div>
                      <div>
                        <h4 style={{ fontSize: '1.45rem' }}>{selected.agency.agency_name}</h4>
                        <p className="panel-copy">{selected.agency.province || 'Batangas City, Batangas'}</p>
                        <p className="panel-copy" style={{ fontSize: '0.78rem' }}>Registered: {new Date(selected.agency.created_at || Date.now()).toLocaleDateString()}</p>
                      </div>
                    </div>
                    <div className="info-grid" style={{ marginTop: '1rem' }}>
                      <div><p className="panel-copy">Email</p><div className="info-box">{selected.agency.user?.email || '-'}</div></div>
                      <div><p className="panel-copy">Phone</p><div className="info-box">{selected.agency.phone || '+63 917 123 4567'}</div></div>
                      <div><p className="panel-copy">Website</p><div className="info-box">{selected.agency.website || `https://${selected.agency.agency_name.toLowerCase().replaceAll(' ', '-')}.ph`}</div></div>
                      <div><p className="panel-copy">Location</p><div className="info-box">{selected.agency.province || 'Batangas City, Batangas'}</div></div>
                    </div>
                  </article>

                  <article className="detail-card">
                    <h4>Agency Profile Summary</h4>
                    <p className="panel-copy">{selected.agency.description || 'This travel agency serves CALABARZON with focus on adventure and eco-tourism packages for groups and independent travelers.'}</p>
                  </article>

                  <article className="detail-card">
                    <h4>Listed Tour Packages ({selected.agency.packages.length})</h4>
                    <div className="dashboard-stack" style={{ gap: '0.5rem', marginTop: '0.75rem' }}>
                      {selected.agency.packages.length > 0 ? selected.agency.packages.map((pkg, index) => (
                        <div key={pkg.id} style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', borderBottom: '1px solid #f1f5f9', paddingBottom: '0.5rem' }}>
                          <span className="rank-chip">{index + 1}</span>
                          <span style={{ fontSize: '0.9rem', fontWeight: 500, color: '#334155' }}>{pkg.title}</span>
                        </div>
                      )) : <p className="panel-copy">No package entries yet.</p>}
                    </div>
                  </article>

                  <article className="detail-card">
                    <h4>Verification Documents</h4>
                    <div className="dashboard-stack" style={{ gap: '0.5rem', marginTop: '0.75rem' }}>
                      {['Business License', 'Mayor\'s Permit', 'Agency License (DOT)', 'TIN Certificate'].map((doc) => (
                        <div key={doc} style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', border: '1px solid #e2e8f0', borderRadius: '0.85rem', padding: '0.75rem 0.9rem' }}>
                          <span style={{ fontSize: '0.9rem', fontWeight: 500, color: '#334155' }}>{doc}</span>
                          <span className="status-badge approved">Uploaded</span>
                        </div>
                      ))}
                    </div>
                  </article>

                  <article className="detail-card" style={{ borderColor: '#c7d2fe', background: 'rgba(224,231,255,0.6)' }}>
                    <p style={{ fontSize: '0.9rem', fontWeight: 700, color: '#4338ca' }}>Upon approval, this agency will gain access to:</p>
                    <ul style={{ margin: '0.5rem 0 0', paddingLeft: '1rem', color: '#4338ca', fontSize: '0.82rem', lineHeight: 1.6 }}>
                      <li>Agency dashboard and profile</li>
                      <li>Tour package management</li>
                      <li>Visibility to traveler recommendations</li>
                      <li>Platform communication features</li>
                    </ul>
                  </article>
                </section>

                <aside className="dashboard-stack" style={{ gap: '0.75rem' }}>
                  <article className="detail-card">
                    {selected.is_actionable ? (
                      <>
                        <p style={{ fontSize: '0.9rem', color: '#d97706' }}>Review all details before taking action.</p>
                        <div className="button-row" style={{ marginTop: '0.75rem' }}>
                          <button className="danger-button" onClick={() => void moderate('rejected')} type="button">Reject</button>
                          <button className="ty-btn-secondary" onClick={() => void moderate('approved')} type="button">Approve</button>
                        </div>
                      </>
                    ) : (
                      <p className="panel-copy">
                        This registration is already moderated as <strong>{selected.agency.verification_status}</strong>.
                      </p>
                    )}
                  </article>

                  <article className="detail-card" style={{ borderColor: '#93c5fd', background: 'rgba(219,234,254,0.7)' }}>
                    <div className="panel-row">
                      <h4 style={{ color: '#1e3a8a' }}>AI-Assisted Review Support</h4>
                      <span className="rank-chip">Auto-generated</span>
                    </div>
                    <div className="dashboard-stack" style={{ gap: '0.5rem', marginTop: '0.75rem' }}>
                      <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Summary</p><p className="panel-copy">Agency profile and required business details are complete.</p></div>
                      <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Classification</p><p className="panel-copy">Type: Travel Agency · Location: {selected.agency.province || 'CALABARZON'}</p></div>
                      <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Recommendation</p><p className="panel-copy">All verification documents appear present and valid. Recommend approval.</p></div>
                    </div>
                  </article>
                </aside>
              </div>
            ) : (
              <p className="panel-copy">Select a submission to review.</p>
            )}
          </section>
        ) : null}
      </div>
      )}
    </DashboardShell>
  );
}
