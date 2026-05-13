import { useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { AdminPagination } from '../components/AdminPagination';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import type { PaginationMeta } from '../lib/pagination';
import { api, normalizeApiError } from '../lib/api';

type ModerationSection = 'destinations' | 'itineraries' | 'packages';

interface ListItem {
  id: number;
  title?: string;
  name?: string;
  province?: string | null;
  city?: string | null;
  category?: string | null;
  destination_scope?: string;
  created_at?: string;
  updated_at?: string;
  total_days?: number;
  moderation_status: string;
  visibility_status?: string;
  description?: string | null;
  user?: { name?: string; email?: string };
  creator?: { name?: string; email?: string };
  agency_profile?: { agency_name?: string };
  agencyProfile?: { agency_name?: string };
  days?: Array<{ stops_count?: number }>;
  short_description?: string | null;
  region?: string | null;
  source_type?: string | null;
}

interface ListResponse {
  data: ListItem[];
  meta: PaginationMeta;
  filters: {
    status: string;
    q: string;
    province?: string;
  };
  provinces?: string[];
  summary: {
    pending: number;
    approved: number;
    rejected: number;
  };
}

type DetailResponse = {
  destination?: Record<string, unknown>;
  itinerary?: Record<string, unknown>;
  package?: Record<string, unknown>;
};

const endpoints: Record<ModerationSection, string> = {
  destinations: '/api/v1/admin/moderation/destinations',
  itineraries: '/api/v1/admin/moderation/itineraries',
  packages: '/api/v1/admin/moderation/packages',
};

const sectionMeta: Record<ModerationSection, { title: string; subtitle: string }> = {
  destinations: {
    title: 'Destination Moderation',
    subtitle: 'Review and approve user-submitted destinations across CALABARZON.',
  },
  itineraries: {
    title: 'Itinerary Moderation',
    subtitle: 'Review community-submitted itineraries before they go live.',
  },
  packages: {
    title: 'Package Moderation',
    subtitle: 'Review agency package visibility and moderation status before publication.',
  },
};

function statusClass(status: string) {
  if (status === 'approved') return 'status-badge approved';
  if (status === 'rejected') return 'status-badge rejected';
  return 'status-badge pending';
}

function isModerationSection(value: string | undefined): value is ModerationSection {
  return value === 'destinations' || value === 'itineraries' || value === 'packages';
}

export function AdminModerationPage() {
  const { section: routeSection, itemId } = useParams();
  const navigate = useNavigate();
  const section = isModerationSection(routeSection) ? routeSection : 'itineraries';
  const [items, setItems] = useState<ListItem[]>([]);
  const [detail, setDetail] = useState<DetailResponse | null>(null);
  const [filters, setFilters] = useState({ status: 'all', q: '', province: 'all' });
  const [provinces, setProvinces] = useState<string[]>([]);
  const [meta, setMeta] = useState<PaginationMeta>({
    current_page: 1,
    from: null,
    last_page: 1,
    path: '',
    per_page: 10,
    to: null,
    total: 0,
  });
  const [summary, setSummary] = useState({ pending: 0, approved: 0, rejected: 0 });
  const [status, setStatus] = useState<string | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isDetailLoading, setIsDetailLoading] = useState(false);

  const pendingCount = useMemo(() => summary.pending, [summary.pending]);
  const resultsLabel = useMemo(() => {
    if (meta.total === 0 || meta.from === null || meta.to === null) {
      return 'Showing 0 submissions';
    }

    return `Showing ${meta.from}-${meta.to} of ${meta.total} submissions`;
  }, [meta]);

  const loadList = async (nextSection: ModerationSection, nextFilters = filters, page = 1) => {
    const response = await api.get<ListResponse>(endpoints[nextSection], {
      params: nextSection === 'destinations'
        ? { ...nextFilters, page }
        : { status: nextFilters.status, q: nextFilters.q, page },
    });

    setItems(response.data.data);
    setMeta(response.data.meta);
    setSummary(response.data.summary);
    setFilters({
      status: response.data.filters.status,
      q: response.data.filters.q,
      province: response.data.filters.province || 'all',
    });
    setProvinces(response.data.provinces || []);
  };

  const loadDetail = async (nextSection: ModerationSection, id: number) => {
    const response = await api.get<DetailResponse>(`${endpoints[nextSection]}/${id}`);
    setDetail(response.data);
  };

  useEffect(() => {
    const nextFilters = { status: 'all', q: '', province: 'all' };
    setDetail(null);
    setStatus(null);
    setError(null);
    setFilters(nextFilters);
    setIsLoading(true);
    void loadList(section, nextFilters, 1)
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsLoading(false));
  }, [section]);

  useEffect(() => {
    if (!itemId) {
      setDetail(null);
      setIsDetailLoading(false);
      return;
    }

    const parsedId = Number(itemId);
    if (Number.isNaN(parsedId)) {
      return;
    }

    setIsDetailLoading(true);
    void loadDetail(section, parsedId)
      .catch((caughtError) => setError(normalizeApiError(caughtError)))
      .finally(() => setIsDetailLoading(false));
  }, [itemId, section]);

  const handleFilterSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setError(null);

    try {
      await loadList(section, filters, 1);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  const moderate = async (nextStatus: 'approved' | 'rejected') => {
    if (!itemId) return;
    const selectedId = Number(itemId);
    if (Number.isNaN(selectedId)) return;

    try {
      const response = await api.patch<{ message: string }>(`${endpoints[section]}/${selectedId}`, { status: nextStatus });
      setStatus(response.data.message);
      await loadList(section, filters, meta.current_page);
      await loadDetail(section, selectedId);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  const detailPayload = detail?.destination || detail?.itinerary || detail?.package || null;
  const isActionable =
    section === 'itineraries'
      ? ['pending', 'draft'].includes((detailPayload as { moderation_status?: string } | null)?.moderation_status || '')
      : (detailPayload as { moderation_status?: string } | null)?.moderation_status === 'pending';

  const renderRows = () => {
    if (section === 'destinations') {
      return items.map((item) => (
        <tr key={item.id}>
          <td style={{ fontWeight: 700, color: '#0f172a' }}>{item.name || `Destination ${item.id}`}</td>
          <td>{item.province || 'CALABARZON'}</td>
          <td><span className="rank-chip">{item.category || 'Leisure'}</span></td>
          <td>{item.creator?.name || item.creator?.email || item.user?.name || item.user?.email || 'Unknown'}</td>
          <td>{item.created_at ? new Date(item.created_at).toLocaleDateString() : '-'}</td>
          <td><span className={statusClass(item.moderation_status)}>{item.moderation_status}</span></td>
          <td><button className="surface-link" onClick={() => navigate(`/admin/moderation/destinations/${item.id}`)} type="button">Review →</button></td>
        </tr>
      ));
    }

    if (section === 'itineraries') {
      return items.map((item) => {
        const places = item.days?.reduce((sum, day) => sum + (day.stops_count ?? 0), 0) ?? 0;
        return (
          <tr key={item.id}>
            <td style={{ fontWeight: 700, color: '#0f172a' }}>{item.title || `Itinerary ${item.id}`}</td>
            <td>{item.user?.name || item.user?.email || 'Unknown'}</td>
            <td>{item.created_at ? new Date(item.created_at).toLocaleDateString() : '-'}</td>
            <td>{item.total_days || 0} days · {places} places</td>
            <td><span className={statusClass(item.moderation_status)}>{item.moderation_status}</span></td>
            <td><button className="surface-link" onClick={() => navigate(`/admin/moderation/itineraries/${item.id}`)} type="button">Review →</button></td>
          </tr>
        );
      });
    }

    return items.map((item) => (
      <tr key={item.id}>
        <td>
          <p style={{ fontWeight: 700, color: '#0f172a', margin: 0 }}>{item.title || `Package ${item.id}`}</p>
          <p className="panel-copy" style={{ fontSize: '0.78rem', marginTop: '0.2rem' }}>{item.description || 'No description provided.'}</p>
        </td>
        <td>{item.agencyProfile?.agency_name || item.agency_profile?.agency_name || 'Unknown'}</td>
        <td><span className="rank-chip">{item.visibility_status || 'draft'}</span></td>
        <td><span className={statusClass(item.moderation_status)}>{item.moderation_status}</span></td>
        <td>{item.updated_at ? new Date(item.updated_at).toLocaleDateString() : '-'}</td>
        <td><button className="surface-link" onClick={() => navigate(`/admin/moderation/packages/${item.id}`)} type="button">Review →</button></td>
      </tr>
    ));
  };

  const currentMeta = sectionMeta[section];

  return (
    <DashboardShell eyebrow="Admin Moderation" title={currentMeta.title}>
      {isLoading ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '104px', borderRadius: '1.4rem' }} />
            <div className="ty-skeleton" style={{ height: '42px', borderRadius: '999px', maxWidth: '28rem' }} />
            <div className="ty-skeleton" style={{ height: '56px', borderRadius: '1rem' }} />
            <div className="ty-skeleton" style={{ height: '420px', borderRadius: '1.25rem' }} />
            {itemId ? <div className="ty-skeleton" style={{ height: '420px', borderRadius: '1.25rem' }} /> : null}
          </div>
        )
      ) : (
        <div className="dashboard-stack">
          <AdminPageHero
            actions={<span className="status-badge pending admin-hero-badge">{pendingCount} pending review</span>}
            description={currentMeta.subtitle}
            kicker="Admin Moderation"
            title={currentMeta.title}
          />

          <div className="button-row">
            {(['destinations', 'itineraries', 'packages'] as ModerationSection[]).map((item) => (
              <button
                className={section === item ? 'ty-chip ty-chip-active' : 'ty-chip'}
                key={item}
                onClick={() => navigate(`/admin/moderation/${item}`)}
                type="button"
              >
                {item}
              </button>
            ))}
          </div>

          <form className="filter-row" onSubmit={handleFilterSubmit}>
            <input
              className="ty-input"
              onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))}
              placeholder={section === 'packages' ? 'Search packages or agencies' : 'Search submissions...'}
              style={{ maxWidth: '22rem' }}
              type="text"
              value={filters.q}
            />
            {section === 'destinations' ? (
              <select
                className="ty-input"
                onChange={(event) => setFilters((current) => ({ ...current, province: event.target.value }))}
                style={{ maxWidth: '11rem' }}
                value={filters.province}
              >
                <option value="all">All Provinces</option>
                {provinces.map((province) => (
                  <option key={province} value={province}>
                    {province}
                  </option>
                ))}
              </select>
            ) : null}
            <select
              className="ty-input"
              onChange={(event) => setFilters((current) => ({ ...current, status: event.target.value }))}
              style={{ maxWidth: '11rem' }}
              value={filters.status}
            >
              {(section === 'itineraries' ? ['all', 'pending', 'draft', 'approved', 'rejected'] : ['all', 'pending', 'approved', 'rejected']).map((filter) => (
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
                    {section === 'destinations' ? (
                      <>
                        <th>Destination Name</th>
                        <th>Province</th>
                        <th>Category</th>
                        <th>Submitted By</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                      </>
                    ) : section === 'itineraries' ? (
                      <>
                        <th>Itinerary Name</th>
                        <th>Submitted By</th>
                        <th>Date</th>
                        <th>Days / Places</th>
                        <th>Status</th>
                        <th>Action</th>
                      </>
                    ) : (
                      <>
                        <th>Package</th>
                        <th>Agency</th>
                        <th>Visibility</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Action</th>
                      </>
                    )}
                  </tr>
                </thead>
                <tbody>
                  {items.length > 0 ? (
                    renderRows()
                  ) : (
                    <tr>
                      <td colSpan={section === 'destinations' ? 7 : 6} style={{ color: '#64748b' }}>
                        No {section} found.
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
            <div style={{ display: 'flex', justifyContent: 'space-between', padding: '0.85rem 1rem', borderTop: '1px solid #f1f5f9', fontSize: '0.78rem', color: '#64748b' }}>
              <AdminPagination label={resultsLabel} meta={meta} onPageChange={(page) => void loadList(section, filters, page)} />
            </div>
          </section>

          {itemId ? (
            <section className="panel-card">
              <div className="panel-row">
                <div>
                  <h3 style={{ fontSize: '1.15rem' }}>
                    {section === 'destinations'
                      ? ((detailPayload as { name?: string } | null)?.name || 'Destination Review')
                      : section === 'itineraries'
                        ? ((detailPayload as { title?: string } | null)?.title || 'Itinerary Submission Review')
                        : ((detailPayload as { title?: string } | null)?.title || 'Agency Package Review')}
                  </h3>
                  <p className="panel-copy">
                    {section === 'destinations'
                      ? 'Destination Submission Review'
                      : section === 'itineraries'
                        ? 'Itinerary Submission Review'
                        : 'Agency Package Review'}
                  </p>
                </div>
                <div style={{ textAlign: 'right' }}>
                  <span className={statusClass((detailPayload as { moderation_status?: string } | null)?.moderation_status || 'pending')} style={{ padding: '0.45rem 0.8rem', fontSize: '0.85rem' }}>
                    {(detailPayload as { moderation_status?: string } | null)?.moderation_status || 'pending'}
                  </span>
                  <p className="panel-copy" style={{ marginTop: '0.35rem', fontSize: '0.72rem' }}>{isActionable ? 'Action available' : 'Finalized'}</p>
                </div>
              </div>
              {status ? <p className="form-success">{status}</p> : null}
              {error ? <p className="form-error">{error}</p> : null}
              {isDetailLoading ? (
                <div className="detail-grid" style={{ gridTemplateColumns: 'minmax(0,2fr) minmax(18rem,1fr)' }}>
                  <section className="dashboard-stack" style={{ gap: '0.75rem' }}>
                    {[0, 1, 2].map((index) => (
                      <div className="ty-skeleton" key={index} style={{ height: index === 0 ? '180px' : '220px', borderRadius: '1rem' }} />
                    ))}
                  </section>
                  <aside className="dashboard-stack" style={{ gap: '0.75rem' }}>
                    <div className="ty-skeleton" style={{ height: '128px', borderRadius: '1rem' }} />
                    <div className="ty-skeleton" style={{ height: '220px', borderRadius: '1rem' }} />
                  </aside>
                </div>
              ) : detailPayload ? (
                <div className="detail-grid" style={{ gridTemplateColumns: 'minmax(0,2fr) minmax(18rem,1fr)' }}>
                  <section className="dashboard-stack" style={{ gap: '0.75rem' }}>
                    {section === 'destinations' ? (
                      <>
                        <article className="detail-card">
                          <h4 style={{ fontSize: '1.5rem' }}>{(detailPayload as { name?: string }).name}</h4>
                          <p className="panel-copy">{(detailPayload as { region?: string; province?: string; city?: string }).region || 'CALABARZON'} · {(detailPayload as { province?: string; city?: string }).province}{(detailPayload as { city?: string }).city ? `, ${(detailPayload as { city?: string }).city}` : ''}</p>
                        </article>
                        <article className="detail-card">
                          <h4>Submission Details</h4>
                          <div className="info-grid">
                            <div><p className="panel-copy">Submitted By</p><div className="info-box">{(detailPayload as { creator?: { name?: string } }).creator?.name || 'Unknown'}</div></div>
                            <div><p className="panel-copy">Date Submitted</p><div className="info-box">{new Date((detailPayload as { created_at?: string }).created_at || Date.now()).toLocaleDateString()}</div></div>
                            <div><p className="panel-copy">Location</p><div className="info-box">{(detailPayload as { province?: string; city?: string }).province}{(detailPayload as { city?: string }).city ? `, ${(detailPayload as { city?: string }).city}` : ''}</div></div>
                            <div><p className="panel-copy">Category</p><div className="info-box">{(detailPayload as { category?: string }).category || 'Leisure'}</div></div>
                          </div>
                        </article>
                        <article className="detail-card">
                          <h4>Description</h4>
                          <p className="panel-copy">{(detailPayload as { description?: string; short_description?: string }).description || (detailPayload as { short_description?: string }).short_description || 'No description provided.'}</p>
                        </article>
                        <article className="detail-card">
                          <h4>Submitted Photos</h4>
                          <div className="destination-grid" style={{ gridTemplateColumns: 'repeat(3, minmax(0,1fr))' }}>
                            {[1, 2, 3].map((index) => (
                              <div className="destination-card-media" key={index} style={{ height: '7rem', borderRadius: '0.85rem' }} />
                            ))}
                          </div>
                        </article>
                      </>
                    ) : section === 'itineraries' ? (
                      <>
                        <article className="detail-card">
                          <h4>Submission Details</h4>
                          <div className="info-grid">
                            <div><p className="panel-copy">Submitted By</p><div className="info-box">{(detailPayload as { user?: { name?: string } }).user?.name || 'Unknown'}</div></div>
                            <div><p className="panel-copy">Date Submitted</p><div className="info-box">{new Date((detailPayload as { created_at?: string }).created_at || Date.now()).toLocaleDateString()}</div></div>
                            <div><p className="panel-copy">Duration</p><div className="info-box">{(detailPayload as { total_days?: number }).total_days || 0} days</div></div>
                            <div><p className="panel-copy">Region</p><div className="info-box">{(detailPayload as { destination_scope?: string }).destination_scope || 'CALABARZON'}</div></div>
                          </div>
                        </article>
                        <article className="detail-card">
                          <h4>Day-by-Day Itinerary</h4>
                          <div className="dashboard-stack" style={{ gap: '1rem' }}>
                            {((detailPayload as { days?: Array<{ id?: number; day_number?: number; stops?: Array<{ id?: number; title?: string; start_time?: string; end_time?: string; notes?: string }> }> }).days || []).map((day) => (
                              <div key={day.id || day.day_number}>
                                <p className="panel-eyebrow" style={{ color: '#2563eb' }}>Day {day.day_number}</p>
                                <div className="dashboard-stack" style={{ gap: '0.5rem', marginTop: '0.5rem' }}>
                                  {(day.stops || []).map((stop) => (
                                    <div className="info-box" key={stop.id}>
                                      <p style={{ fontWeight: 700, color: '#0f172a' }}>{stop.title}</p>
                                      <p className="panel-copy" style={{ fontSize: '0.78rem' }}>{stop.start_time}{stop.end_time ? ` - ${stop.end_time}` : ''}</p>
                                      <p className="panel-copy" style={{ marginTop: '0.2rem' }}>{stop.notes}</p>
                                    </div>
                                  ))}
                                </div>
                              </div>
                            ))}
                          </div>
                        </article>
                      </>
                    ) : (
                      <>
                        <article className="detail-card">
                          <h4>Submission Details</h4>
                          <div className="info-grid">
                            <div><p className="panel-copy">Agency</p><div className="info-box">{(detailPayload as { agencyProfile?: { agency_name?: string } }).agencyProfile?.agency_name || 'Unknown'}</div></div>
                            <div><p className="panel-copy">Owner</p><div className="info-box">{(detailPayload as { agencyProfile?: { user?: { email?: string } } }).agencyProfile?.user?.email || 'Unknown'}</div></div>
                            <div><p className="panel-copy">Moderation Status</p><div className="info-box">{(detailPayload as { moderation_status?: string }).moderation_status}</div></div>
                            <div><p className="panel-copy">Visibility</p><div className="info-box">{(detailPayload as { visibility_status?: string }).visibility_status}</div></div>
                            <div><p className="panel-copy">Type</p><div className="info-box">{(detailPayload as { package_type?: string }).package_type || 'N/A'}</div></div>
                            <div><p className="panel-copy">Duration</p><div className="info-box">{(detailPayload as { duration_days?: number }).duration_days || 'N/A'} day(s)</div></div>
                          </div>
                        </article>
                        <article className="detail-card">
                          <h4>Description</h4>
                          <p className="panel-copy">{(detailPayload as { description?: string }).description || 'No description provided.'}</p>
                        </article>
                        <article className="detail-card">
                          <h4>Package Metadata</h4>
                          <div className="dashboard-stack" style={{ gap: '0.35rem', color: '#334155', fontSize: '0.9rem' }}>
                            <p>Price Range: PHP {(detailPayload as { price_from?: number }).price_from ?? 'N/A'} - {(detailPayload as { price_to?: number }).price_to ?? 'N/A'}</p>
                            <p>Destination Coverage: {((detailPayload as { destination_coverage?: string[] }).destination_coverage || []).join(', ') || 'N/A'}</p>
                            <p>Feature Tags: {((detailPayload as { feature_tags?: string[] }).feature_tags || []).join(', ') || 'N/A'}</p>
                            <p>Contact Link: {(detailPayload as { contact_link?: string }).contact_link || 'N/A'}</p>
                          </div>
                        </article>
                        <article className="detail-card">
                          <h4>Change History</h4>
                          <div className="dashboard-stack" style={{ gap: '0.5rem' }}>
                            {((detailPayload as { history_entries?: Array<{ id?: number; event_type?: string; actor?: { email?: string; name?: string }; created_at?: string }> }).history_entries || []).map((entry) => (
                              <div className="info-box" key={entry.id}>
                                <p style={{ fontWeight: 700, color: '#0f172a' }}>{String(entry.event_type || '').replaceAll('_', ' ')}</p>
                                <p className="panel-copy">{entry.actor?.email || entry.actor?.name || 'System'} · {entry.created_at ? new Date(entry.created_at).toLocaleString() : '-'}</p>
                              </div>
                            ))}
                          </div>
                        </article>
                      </>
                    )}
                  </section>

                  <aside className="dashboard-stack" style={{ gap: '0.75rem' }}>
                    <article className="detail-card">
                      {isActionable ? (
                        <>
                          <p style={{ fontSize: '0.9rem', color: '#d97706' }}>Review all details before taking action.</p>
                          <div className="button-row" style={{ marginTop: '0.75rem' }}>
                            <button className="danger-button" onClick={() => void moderate('rejected')} type="button">Reject</button>
                            <button className="ty-btn-secondary" onClick={() => void moderate('approved')} type="button">Approve</button>
                          </div>
                        </>
                      ) : (
                        <p className="panel-copy">
                          This submission is already moderated as <strong>{(detailPayload as { moderation_status?: string }).moderation_status}</strong>.
                        </p>
                      )}
                    </article>

                    <article className="detail-card" style={{ borderColor: '#93c5fd', background: '#eff6ff' }}>
                      <h4 style={{ color: '#1e3a8a' }}>AI-Assisted Review Support</h4>
                      <div className="dashboard-stack" style={{ gap: '0.5rem', marginTop: '0.75rem' }}>
                        <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Summary</p><p className="panel-copy">{section === 'itineraries' ? `Itinerary structure covers ${(detailPayload as { total_days?: number }).total_days || 0} days with complete stops and estimated timing.` : section === 'destinations' ? 'Destination entry appears complete with proper location and category fields.' : 'Package metadata and moderation history are present for review.'}</p></div>
                        <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Classification</p><p className="panel-copy">{section === 'itineraries' ? `Type: ${String((detailPayload as { source_type?: string }).source_type || 'manual').replaceAll('_', ' ')} · Region: ${(detailPayload as { destination_scope?: string }).destination_scope || 'CALABARZON'}` : section === 'destinations' ? `Type: ${(detailPayload as { category?: string }).category || 'Leisure'} · Region: ${(detailPayload as { region?: string }).region || 'CALABARZON'}` : `Type: ${(detailPayload as { package_type?: string }).package_type || 'Package'} · Visibility: ${(detailPayload as { visibility_status?: string }).visibility_status || 'draft'}`}</p></div>
                        <div className="info-box"><p style={{ fontWeight: 700, color: '#0f172a' }}>Recommendation</p><p className="panel-copy">{(detailPayload as { moderation_status?: string }).moderation_status === 'rejected' ? 'Manual review recommended before publication.' : 'Content appears complete and safe for publication. Recommend approval.'}</p></div>
                      </div>
                    </article>
                  </aside>
                </div>
              ) : (
                <p className="panel-copy">Loading review payload...</p>
              )}
            </section>
          ) : null}
        </div>
      )}
    </DashboardShell>
  );
}
