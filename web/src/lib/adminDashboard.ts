import { api } from './api';
import { readSessionJson, writeSessionJson } from './browserStorage';

export interface AdminDashboardData {
  stats: Record<string, number>;
  user_growth: Record<string, number>;
  destination_submissions: Record<string, number>;
  recent_activity: Array<{ text: string; time: string }>;
}

const ADMIN_DASHBOARD_CACHE_KEY = 'tourlyyours.admin.dashboard.payload';
const ADMIN_DASHBOARD_CACHE_TTL_MS = 30_000;

type CachedAdminDashboardData = {
  cachedAt: number;
  payload: AdminDashboardData;
};

let adminDashboardRequest: Promise<AdminDashboardData> | null = null;

function readCachedEntry() {
  const cached = readSessionJson<CachedAdminDashboardData>(ADMIN_DASHBOARD_CACHE_KEY);

  if (!cached) {
    return null;
  }

  if (Date.now() - cached.cachedAt > ADMIN_DASHBOARD_CACHE_TTL_MS) {
    return null;
  }

  return cached;
}

export function readCachedAdminDashboardData() {
  return readCachedEntry()?.payload ?? null;
}

export function cacheAdminDashboardData(payload: AdminDashboardData) {
  writeSessionJson(ADMIN_DASHBOARD_CACHE_KEY, {
    cachedAt: Date.now(),
    payload,
  });

  return payload;
}

export async function loadAdminDashboardData() {
  const cached = readCachedEntry();
  if (cached) {
    return cached.payload;
  }

  if (adminDashboardRequest) {
    return adminDashboardRequest;
  }

  adminDashboardRequest = api
    .get<AdminDashboardData>('/api/v1/admin/dashboard')
    .then((response) => cacheAdminDashboardData(response.data))
    .finally(() => {
      adminDashboardRequest = null;
    });

  return adminDashboardRequest;
}
