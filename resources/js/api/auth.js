const TOKEN_KEY = 'pui_token';
const USER_KEY = 'pui_user';

export function saveAuth(token, user) {
  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export function clearAuth() {
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(USER_KEY);
}

export function getToken() {
  return localStorage.getItem(TOKEN_KEY);
}

export function getCurrentUser() {
  const payload = localStorage.getItem(USER_KEY);
  return payload ? JSON.parse(payload) : null;
}

export function isAuthenticated() {
  return Boolean(getToken());
}
