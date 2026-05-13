import { useEffect, useState } from 'react';
import { AdminPagination } from '../components/AdminPagination';
import { AdminPageHero } from '../components/AdminPageHero';
import { DashboardShell } from '../components/DashboardShell';
import type { PaginationMeta } from '../lib/pagination';
import { api, normalizeApiError } from '../lib/api';

interface UserItem {
  id: number;
  name: string;
  email: string;
  role: 'traveler' | 'travel_agency' | 'admin';
  account_status: string;
  created_at?: string;
  itineraries_count?: number;
  agency_profile?: { packages_count?: number };
}

interface UserManagementResponse {
  data: UserItem[];
  meta: PaginationMeta;
  filters: { role: string; status: string; q: string };
}

function statusClass(status: string) {
  if (status === 'active') return 'status-badge approved';
  if (status === 'suspended') return 'status-badge rejected';
  return 'status-badge pending';
}

export function AdminUserManagementPage() {
  const [data, setData] = useState<UserManagementResponse | null>(null);
  const [filters, setFilters] = useState({ role: 'all', status: 'all', q: '' });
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
    const response = await api.get<UserManagementResponse>('/api/v1/admin/user-management', {
      params: { ...nextFilters, page },
    });
    setData(response.data);
    setMeta(response.data.meta);
    setFilters(response.data.filters);
  };

  useEffect(() => {
    void load().catch((caughtError) => setError(normalizeApiError(caughtError)));
  }, []);

  const updateStatus = async (user: UserItem) => {
    try {
      await api.patch(`/api/v1/admin/user-management/${user.id}`, {
        account_status: user.account_status === 'suspended' ? 'active' : 'suspended',
      });
      await load(filters, meta.current_page);
    } catch (caughtError) {
      setError(normalizeApiError(caughtError));
    }
  };

  const resultsLabel = meta.total > 0 && meta.from !== null && meta.to !== null
    ? `Showing ${meta.from}-${meta.to} of ${meta.total} users`
    : 'Showing 0 users';

  return (
    <DashboardShell eyebrow="User Controls" title="User Management">
      {!data ? (
        error ? (
          <div className="panel-card">{error}</div>
        ) : (
          <div className="dashboard-stack">
            <div className="ty-skeleton" style={{ height: '104px', borderRadius: '1.4rem' }} />
            <div className="ty-skeleton" style={{ height: '54px', borderRadius: '1rem' }} />
            <div className="ty-skeleton" style={{ height: '420px', borderRadius: '1.25rem' }} />
          </div>
        )
      ) : (
        <div className="dashboard-stack">
          <AdminPageHero
            actions={
              <form className="admin-hero-control-form" onSubmit={(event) => { event.preventDefault(); void load(filters, 1); }}>
                <select className="ty-input" onChange={(event) => setFilters((current) => ({ ...current, role: event.target.value }))} value={filters.role}>
                  {['all', 'traveler', 'travel_agency', 'admin'].map((role) => (
                    <option key={role} value={role}>{role === 'all' ? 'All Roles' : role.replaceAll('_', ' ')}</option>
                  ))}
                </select>
                <select className="ty-input" onChange={(event) => setFilters((current) => ({ ...current, status: event.target.value }))} value={filters.status}>
                  {['all', 'active', 'pending', 'suspended'].map((status) => (
                    <option key={status} value={status}>{status === 'all' ? 'All Status' : status}</option>
                  ))}
                </select>
                <button className="ty-btn-secondary" type="submit">Apply</button>
              </form>
            }
            description="Manage travelers, agencies, and admin accounts."
            kicker="User Controls"
            title="User Management"
          />

          <section className="reports-board">
            <div style={{ borderBottom: '1px solid #f1f5f9', padding: '1rem' }}>
              <form onSubmit={(event) => { event.preventDefault(); void load(filters); }}>
                <input className="ty-input" onChange={(event) => setFilters((current) => ({ ...current, q: event.target.value }))} placeholder="Search users by name or email..." style={{ maxWidth: '28rem' }} value={filters.q} />
              </form>
            </div>
            <div className="reports-table-wrap">
              <table className="reports-table">
                <thead>
                  <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Activity</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  {data.data.length > 0 ? data.data.map((user) => (
                    <tr key={user.id}>
                      <td>
                        <p style={{ fontWeight: 700, color: '#0f172a', margin: 0 }}>{user.name}</p>
                        <p className="panel-copy" style={{ fontSize: '0.78rem', marginTop: '0.2rem' }}>{user.email}</p>
                      </td>
                      <td><span className="rank-chip">{user.role.replaceAll('_', ' ')}</span></td>
                      <td><span className={statusClass(user.account_status)}>{user.account_status}</span></td>
                      <td>{user.created_at ? new Date(user.created_at).toLocaleDateString() : '-'}</td>
                      <td>
                        {user.role === 'traveler'
                          ? `${user.itineraries_count || 0} trips`
                          : user.role === 'travel_agency'
                            ? `${user.agency_profile?.packages_count || 0} packages`
                            : 'Admin activity'}
                      </td>
                      <td>
                        <button className={user.account_status === 'suspended' ? 'surface-link' : 'form-error'} onClick={() => void updateStatus(user)} style={{ background: 'none', border: 0, cursor: 'pointer', fontWeight: 700 }} type="button">
                          {user.account_status === 'suspended' ? 'Activate' : 'Suspend'}
                        </button>
                      </td>
                    </tr>
                  )) : (
                    <tr>
                      <td colSpan={6} style={{ color: '#64748b' }}>No users found.</td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
            <div style={{ display: 'flex', justifyContent: 'space-between', padding: '0.85rem 1rem', borderTop: '1px solid #f1f5f9', fontSize: '0.78rem', color: '#64748b' }}>
              <AdminPagination label={resultsLabel} meta={meta} onPageChange={(page) => void load(filters, page)} />
            </div>
          </section>
          {error ? <p className="form-error">{error}</p> : null}
        </div>
      )}
    </DashboardShell>
  );
}
