import { getToken, clearSession } from './authService';
import { extractFetchError } from '../utils/apiError';

// Default /api uses nginx proxy in Docker (same origin as the UI). Override for local `npm start` → http://localhost:8000/api
const API_BASE = (process.env.REACT_APP_API_BASE_URL || '/api').replace(/\/$/, '');

const request = async (path, options = {}) => {
  const headers = {
    Accept: 'application/json',
    ...(options.body && !(options.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {}),
    ...options.headers,
  };
  const token = getToken();
  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  const response = await fetch(`${API_BASE}${path}`, { ...options, headers });

  if (response.status === 401) {
    clearSession();
    throw new Error('Session expired. Please sign in again.');
  }

  if (!response.ok) {
    const text = await response.text();
    let message = text;
    try {
      const json = JSON.parse(text);
      message = json.message || json.error || text;
    } catch {
      // plain text error from API
    }
    throw new Error(message || `Request failed (${response.status})`);
  }

  if (response.status === 204) {
    return null;
  }
  const contentType = response.headers.get('content-type') || '';
  if (contentType.includes('application/json')) {
    return response.json();
  }

  return response;
};

export const hrApi = {
  baseUrl: API_BASE,
  login: async (username, password) => {
    const response = await fetch(`${API_BASE}/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ username, password }),
    });
    if (!response.ok) {
      throw new Error(await extractFetchError(response, 'Invalid username or password.'));
    }
    return response.json();
  },
  me: () => request('/me'),
  dashboard: siteId => request(`/dashboard${siteId ? `?site_id=${siteId}` : ''}`),
  sites: () => request('/sites'),
  createSite: body => request('/sites', { method: 'POST', body: JSON.stringify(body) }),
  employees: siteId => request(`/employees${siteId ? `?site_id=${siteId}` : ''}`),
  createEmployee: body => request('/employees', { method: 'POST', body: JSON.stringify(body) }),
  updateEmployee: (id, body) => request(`/employees/${id}`, { method: 'PUT', body: JSON.stringify(body) }),
  assignCrew: (id, body) => request(`/employees/${id}/assign-crew`, { method: 'POST', body: JSON.stringify(body) }),
  shiftTypes: () => request('/shift-types'),
  crews: siteId => request(`/crews${siteId ? `?site_id=${siteId}` : ''}`),
  rotationPatterns: () => request('/rotation-patterns'),
  roster: (from, to, siteId) => {
    const params = new URLSearchParams({ from, to });
    if (siteId) params.set('site_id', siteId);
    return request(`/roster?${params}`);
  },
  transport: (date, siteId) => {
    const params = new URLSearchParams();
    if (date) params.set('date', date);
    if (siteId) params.set('site_id', siteId);
    return request(`/transport?${params}`);
  },
  exportRoster: async (from, to, format, siteId) => {
    const params = new URLSearchParams({ from, to, format });
    if (siteId) params.set('site_id', siteId);
    const token = getToken();
    const response = await fetch(`${API_BASE}/exports/roster?${params}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    if (!response.ok) {
      throw new Error('Export failed');
    }
    const blob = await response.blob();
    const ext = format === 'pdf' ? 'pdf' : 'xlsx';
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `roster-${from}-${to}.${ext}`;
    a.click();
    window.URL.revokeObjectURL(url);
  },
};

export default hrApi;