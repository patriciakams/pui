const API_BASE = (import.meta.env.VITE_APP_API_URL || '').replace(/\/$/, '');

function buildApiUrl(path) {
  const normalizedPath = path.startsWith('/') ? path : `/${path}`;

  if (API_BASE.endsWith('/api') && normalizedPath.startsWith('/api/')) {
    return `${API_BASE}${normalizedPath.slice(4)}`;
  }

  return `${API_BASE}${normalizedPath}`;
}

function formatErrorMessage(payload, status) {
  if (payload?.message) {
    return payload.message;
  }

  if (payload?.errors) {
    const firstField = Object.keys(payload.errors)[0];
    const firstMessage = payload.errors[firstField]?.[0];
    if (firstMessage) {
      return firstMessage;
    }
  }

  return status === 419
    ? 'Session expirée. Rechargez la page et réessayez.'
    : 'Erreur réseau';
}

export async function fetchJson(path, options = {}) {
  const token = localStorage.getItem('pui_token');
  const headers = {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    ...options.headers,
  };

  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  const response = await fetch(buildApiUrl(path), {
    credentials: 'include',
    ...options,
    headers,
  });

  if (response.status === 401) {
    localStorage.removeItem('pui_token');
    localStorage.removeItem('pui_user');
  }

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(formatErrorMessage(payload, response.status));
  }

  return payload;
}

export async function fetchFormData(path, formData, options = {}) {
  const token = localStorage.getItem('pui_token');
  const headers = {
    Accept: 'application/json',
    ...options.headers,
  };

  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  const response = await fetch(buildApiUrl(path), {
    credentials: 'include',
    method: options.method || 'POST',
    ...options,
    headers,
    body: formData,
  });

  if (response.status === 401) {
    localStorage.removeItem('pui_token');
    localStorage.removeItem('pui_user');
  }

  const payload = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(formatErrorMessage(payload, response.status));
  }

  return payload;
}
