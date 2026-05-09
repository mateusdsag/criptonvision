/**
 * CryptoVision — Utilitários globais
 */

// ── Formatação ────────────────────────────────────────────────────────
const Fmt = {
  /** Formata número como moeda */
  currency(value, symbol = '$', decimals = 2) {
    if (value == null) return '—';
    if (value >= 1e12) return `${symbol}${(value / 1e12).toFixed(2)}T`;
    if (value >= 1e9)  return `${symbol}${(value / 1e9).toFixed(2)}B`;
    if (value >= 1e6)  return `${symbol}${(value / 1e6).toFixed(2)}M`;
    if (value >= 1e3)  return `${symbol}${(value / 1e3).toFixed(2)}K`;
    return `${symbol}${Number(value).toFixed(decimals)}`;
  },

  /** Formata preço inteligente */
  price(value, currency = 'usd') {
    if (value == null) return '—';
    const sym = currency === 'usd' ? '$' : '€';
    if (value < 0.0001) return `${sym}${value.toFixed(8)}`;
    if (value < 1)      return `${sym}${value.toFixed(6)}`;
    if (value < 100)    return `${sym}${value.toFixed(4)}`;
    return `${sym}${value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
  },

  /** Percentagem com sinal */
  pct(value) {
    if (value == null) return '—';
    const sign = value >= 0 ? '+' : '';
    return `${sign}${Number(value).toFixed(2)}%`;
  },

  /** Data legível */
  date(ts) {
    return new Date(ts).toLocaleDateString('pt-PT', {
      day: '2-digit', month: 'short', year: 'numeric',
    });
  },

  /** Data + hora */
  datetime(ts) {
    return new Date(ts).toLocaleString('pt-PT');
  },
};

// ── Debounce ──────────────────────────────────────────────────────────
function debounce(fn, delay = 300) {
  let timer;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => fn(...args), delay);
  };
}

// ── Toast Notifications ───────────────────────────────────────────────
const Toast = (() => {
  let container;

  function getContainer() {
    if (!container) {
      container = document.getElementById('toast-container');
      if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
      }
    }
    return container;
  }

  function show(message, type = 'info', duration = 3500) {
    const icons = { success: '✅', error: '❌', info: 'ℹ️', warn: '⚠️' };
    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
    getContainer().appendChild(el);

    setTimeout(() => {
      el.classList.add('removing');
      el.addEventListener('animationend', () => el.remove());
    }, duration);
  }

  return {
    success: (m) => show(m, 'success'),
    error:   (m) => show(m, 'error'),
    info:    (m) => show(m, 'info'),
    warn:    (m) => show(m, 'warn'),
  };
})();

// ── LocalStorage helpers ──────────────────────────────────────────────
const Store = {
  get(key, fallback = null) {
    try { return JSON.parse(localStorage.getItem(key)) ?? fallback; }
    catch { return fallback; }
  },
  set(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); }
    catch {}
  },
  remove(key) { localStorage.removeItem(key); },
};

// ── Theme Manager ─────────────────────────────────────────────────────
const ThemeManager = {
  init() {
    const saved = Store.get('cv_theme', 'dark');
    this.apply(saved);
  },
  apply(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    Store.set('cv_theme', theme);
    const btn = document.getElementById('theme-toggle');
    if (btn) btn.textContent = theme === 'dark' ? '☀️' : '🌙';
  },
  toggle() {
    const current = document.documentElement.getAttribute('data-theme') || 'dark';
    this.apply(current === 'dark' ? 'light' : 'dark');
  },
};

// ── Auth State ─────────────────────────────────────────────────────────
const Auth = {
  user: null,

  async init() {
    const res = await ApiClient.auth.me();
    if (res.ok) {
      this.user = res.data.data;
      this._render();
    } else {
      this.user = null;
    }
    return this.user;
  },

  isLoggedIn() { return !!this.user; },

  async logout() {
    await ApiClient.auth.logout();
    this.user = null;
    window.location.href = '../pages/login.html';
  },

  _render() {
    const av = document.querySelector('.user-avatar');
    if (av && this.user) {
      av.textContent = this.user.nome?.charAt(0).toUpperCase() || 'U';
    }
    const nameEl = document.querySelector('.sidebar-user-name');
    if (nameEl && this.user) nameEl.textContent = this.user.nome;
  },
};

// ── Router (SPA simples via hash) ─────────────────────────────────────
function navigateTo(page) {
  window.location.href = page;
}

// ── Skeleton Helper ───────────────────────────────────────────────────
function skeletonRow(cols = 6) {
  return `<tr>${Array.from({ length: cols }, () =>
    '<td><div class="skeleton" style="height:18px;width:80%;border-radius:4px;"></div></td>'
  ).join('')}</tr>`;
}

function skeletonCard() {
  return `<div class="stat-card">
    <div class="skeleton" style="height:14px;width:60%;"></div>
    <div class="skeleton" style="height:28px;width:80%;margin-top:8px;"></div>
    <div class="skeleton" style="height:12px;width:50%;margin-top:6px;"></div>
  </div>`;
}

// ── Sparkline (SVG mini chart) ────────────────────────────────────────
function drawSparkline(container, prices, positive = true) {
  if (!prices || prices.length < 2) { container.innerHTML = ''; return; }
  const w = 80, h = 32;
  const min = Math.min(...prices), max = Math.max(...prices);
  const range = max - min || 1;
  const pts = prices.map((p, i) => {
    const x = (i / (prices.length - 1)) * w;
    const y = h - ((p - min) / range) * (h - 4) - 2;
    return `${x},${y}`;
  }).join(' ');
  const color = positive ? 'var(--green)' : 'var(--red)';
  container.innerHTML = `
    <svg width="${w}" height="${h}" viewBox="0 0 ${w} ${h}">
      <polyline points="${pts}" fill="none" stroke="${color}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`;
}

// ── Change indicator ──────────────────────────────────────────────────
function changeHtml(value) {
  if (value == null) return '—';
  const cls = value >= 0 ? 'change-positive' : 'change-negative';
  const icon = value >= 0 ? '▲' : '▼';
  return `<span class="${cls}">${icon} ${Math.abs(value).toFixed(2)}%</span>`;
}

// ── Init event: theme, sidebar toggle ────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  ThemeManager.init();

  // Theme toggle
  document.getElementById('theme-toggle')?.addEventListener('click', () => ThemeManager.toggle());

  // Sidebar toggle (mobile)
  document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar')?.classList.toggle('open');
  });

  // Dropdown menus
  document.querySelectorAll('[data-dropdown]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const target = document.getElementById(btn.dataset.dropdown);
      target?.classList.toggle('open');
    });
  });

  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu.open, .search-dropdown.open')
      .forEach(m => m.classList.remove('open'));
  });
});