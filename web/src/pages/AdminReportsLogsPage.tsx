import { useEffect, useState } from 'react';
import { AdminPagination } from '../components/AdminPagination';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import type { PaginationMeta } from '../lib/pagination';
import { api, normalizeApiError } from '../lib/api';

interface ReportsResponse {
  data: Array<{
    category: string;
    action: string;
    subject: string;
    performed_by: string;
    target_user: string;
    at: string;
    notes: string;
  }>;
  meta: PaginationMeta;
  filters: { q: string; status: string };
  summary: {
    actions: number;
    approvals: number;
    rejections: number;
    suspensions: number;
  };
}

export function AdminReportsLogsPage() {
  const [data, setData] = useState<ReportsResponse | null>(null);
  const [filters, setFilters] = useState({ q: '', status: 'all' });
  const [meta, setMeta] = useState<PaginationMeta>({
    current_page: 1,
    from: null,
    last_page: 1,
    path: '',
    per_page: 10,
    to: null,
    total: 0,
  });
  const [error, setError] = useState<string | null>(null);

  const load = async (nextFilters = filters, page = 1) => {
    const response = await api.get<ReportsResponse>('/api/v1/admin/reports-logs', { params: { ...nextFilters, page } });
    setData(response.data);
    setMeta(response.data.meta);
    setFilters(response.data.filters);
  };

  const resultsLabel = meta.total > 0 && meta.from !== null && meta.to !== null
    ? `Showing ${meta.from}-${meta.to} of ${meta.total} results`
    : 'Showing 0 results';

  useEffect(() => {
    void load().catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  return (
    <DashboardShell eyebrow="Audit Trail" title="Reports & Logs">
      {!data ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '88px', borderRadius: '1.4rem' }} />
            <section className="reports-summary-grid">
              {[0, 1, 2, 3].map((index) => (
                <div className="ty-skeleton" key={index} style={{ height: '122px', borderRadius: '1rem' }} />
              ))}
            </section>
            <div className="ty-skeleton" style={{ height: '460px', borderRadius: '1.25rem' }} />
          </div>
        )
      ) : (
        <div className="dashboard-stack">
          <AdminPageHero
            actions={
              <div className="admin-hero-stat-group">
                <span className="admin-hero-stat-pill">
                  <strong>{data.summary.actions}</strong>
                  Actions
                </span>
                <span className="admin-hero-stat-pill">
                  <strong>{data.summary.approvals + data.summary.rejections}</strong>
                  Reviews
                </span>
              </div>
            }
            description="Audit trail for moderation, verification, and user management actions."
            kicker="Audit Trail"
            title="Reports & Logs"
          />

          <section className="reports-summary-grid">
            <article className="summary-stat-card"><strong>{data.summary.actions}</strong><p className="panel-copy">Total Actions Logged</p></article>
            <article className="summary-stat-card"><strong>{data.summary.approvals}</strong><p className="panel-copy">Approvals</p></article>
            <article className="summary-stat-card"><strong>{data.summary.rejections}</strong><p className="panel-copy">Rejections</p></article>
            <article className="summary-stat-card"><strong>{data.summary.suspensions}</strong><p className="panel-copy">User Suspensions</p></article>
          </section>

          <section className="reports-board">
            <div style={{ borderBottom: '1px solid #f1f5f9', padding: '1rem' }}>
              <form className="filter-row" onSubmit={(event) => { event.preventDefault(); void load(filters, 1); }}>
                <input className="ty-input" name="q" onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))} placeholder="Search submissions" style={{ maxWidth: '20rem' }} value={filters.q} />
                <select className="ty-input" name="status" onChange={(event) => setFilters((current) => ({ ...current, status: event.target.value }))} style={{ maxWidth: '10rem' }} value={filters.status}>
                  <option value="all">All Status</option>
                  <option value="approved">Approved</option>
                  <option value="rejected">Rejected</option>
                  <option value="pending">Pending</option>
                </select>
                <button className="ty-btn-secondary" type="submit">Apply</button>
              </form>
            </div>
            <div className="reports-table-wrap">
              <table className="reports-table">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Action</th>
                    <th>Subject</th>
                    <th>Performed By</th>
                    <th>Target User</th>
                    <th>Date</th>
                    <th>Notes</th>
                  </tr>
                </thead>
                <tbody>
                  {data.data.length > 0 ? data.data.map((log, index) => {
                    const normalized = log.action.toLowerCase();
                    const kind = normalized.includes('approved') ? 'approved' : normalized.includes('rejected') ? 'rejected' : 'pending';
                    return (
                      <tr key={`${log.subject}-${index}`}>
                        <td><span className="rank-chip">{log.category}</span></td>
                        <td><span className={`status-badge ${kind}`}>{log.action}</span></td>
                        <td style={{ fontWeight: 700, color: '#0f172a' }}>{log.subject}</td>
                        <td>{log.performed_by}</td>
                        <td>{log.target_user}</td>
                        <td>{new Date(log.at).toLocaleString()}</td>
                        <td>{log.notes}</td>
                      </tr>
                    );
                  }) : <tr><td colSpan={7} style={{ color: '#64748b' }}>No logs yet.</td></tr>}
                </tbody>
              </table>
            </div>
            <div style={{ display: 'flex', justifyContent: 'space-between', padding: '0.85rem 1rem', borderTop: '1px solid #f1f5f9', fontSize: '0.78rem', color: '#64748b' }}>
              <AdminPagination label={resultsLabel} meta={meta} onPageChange={(page) => void load(filters, page)} />
            </div>
          </section>
        </div>
      )}
    </DashboardShell>
  );
}
