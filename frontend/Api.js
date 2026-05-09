/**
 * CryptoVision — API Client
 * Centraliza todas as chamadas ao backend e à CoinGecko (via backend).
 */

const API_BASE = '../backend/index.php';

const ApiClient = (() => {

  async function request(method, endpoint, body = null) {
    const opts = {
      method,
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
    };
    if (body) opts.body = JSON.stringify(body);

    try {
      const res  = await fetch(API_BASE + endpoint, opts);
      const json = await res.json();
      return { ok: res.ok, status: res.status, data: json };
    } catch (err) {
      console.error('[ApiClient] Network error:', err);
      return { ok: false, status: 0, data: { message: 'Erro de rede.' } };
    }
  }

  // ── Auth ──────────────────────────────────────────────────
  const auth = {
    register: (d)       => request('POST', '/api/auth/register', d),
    login:    (d)       => request('POST', '/api/auth/login', d),
    logout:   ()        => request('POST', '/api/auth/logout'),
    me:       ()        => request('GET',  '/api/auth/me'),
    password: (d)       => request('PUT',  '/api/auth/password', d),
  };

  // ── Crypto ────────────────────────────────────────────────
  const crypto = {
    markets:  (p = 1, pp = 50, cur = 'usd') =>
      request('GET', `/api/crypto/markets?page=${p}&per_page=${pp}&currency=${cur}`),
    coin:     (id)       => request('GET', `/api/crypto/coin/${id}`),
    history:  (id, days = 7, cur = 'usd') =>
      request('GET', `/api/crypto/history/${id}?days=${days}&currency=${cur}`),
    search:   (q)        => request('GET', `/api/crypto/search?q=${encodeURIComponent(q)}`),
    trending: ()         => request('GET', '/api/crypto/trending'),
    global:   ()         => request('GET', '/api/crypto/global'),
  };

  // ── Favorites ─────────────────────────────────────────────
  const favorites = {
    list:   ()          => request('GET',    '/api/favorites'),
    add:    (crypto_id) => request('POST',   '/api/favorites', { crypto_id }),
    remove: (crypto_id) => request('DELETE', `/api/favorites/${crypto_id}`),
  };

  // ── Alerts ────────────────────────────────────────────────
  const alerts = {
    list:   ()              => request('GET',    '/api/alerts'),
    create: (d)             => request('POST',   '/api/alerts', d),
    cancel: (id)            => request('DELETE', `/api/alerts/${id}`),
  };

  // ── User ──────────────────────────────────────────────────
  const user = {
    updateProfile: (d)  => request('PUT',    '/api/user/profile', d),
    history:       ()   => request('GET',    '/api/user/history'),
    clearHistory:  ()   => request('DELETE', '/api/user/history'),
  };

  return { auth, crypto, favorites, alerts, user };
})();