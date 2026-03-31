(() => {
  const namespace = window.KnifeSearch || (window.KnifeSearch = {});
  const themeId = namespace.theme || "";
  function resolveThemeParam() {
    return themeId ? { theme: themeId } : {};
  }

  const initLoadNotice = () => {
    if (typeof window === "undefined" || typeof document === "undefined") return;

    const navStart = (() => {
      if (performance && performance.timeOrigin) return performance.timeOrigin;
      if (performance && performance.timing && performance.timing.navigationStart) {
        return performance.timing.navigationStart;
      }
      return Date.now();
    })();

    let loaded = false;
    let loadedAt = null;
    let lastActive = null;
    let modal = null;
    const timers = [];

    const ensureStyle = () => {
      if (document.getElementById("loadNoticeStyle")) return;
      const style = document.createElement("style");
      style.id = "loadNoticeStyle";
      style.textContent = `
.load-notice-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:9999}
.load-notice-modal.is-open{display:flex}
.load-notice-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(2px)}
.load-notice-panel{position:relative;width:min(520px,92vw);background:#fff;border-radius:16px;padding:16px 18px;box-shadow:0 20px 60px rgba(15,23,42,.35);color:#0f172a}
.load-notice-title{font-weight:600;margin:0 24px 8px 0}
.load-notice-message{line-height:1.6;color:#334155;white-space:pre-line}
.load-notice-actions{margin-top:12px;text-align:right}
.load-notice-btn{background:#2563eb;color:#fff;border:none;border-radius:10px;padding:8px 14px;cursor:pointer}
.load-notice-close{position:absolute;top:10px;right:10px;border:none;background:transparent;font-size:20px;line-height:1;cursor:pointer;color:#94a3b8}
body.theme-dark .load-notice-panel,html[data-theme="dark"] .load-notice-panel{background:#0f172a;color:#e2e8f0}
body.theme-dark .load-notice-message,html[data-theme="dark"] .load-notice-message{color:#cbd5f5}
body.theme-dark .load-notice-btn,html[data-theme="dark"] .load-notice-btn{background:#3b82f6}
body.theme-dark .load-notice-backdrop,html[data-theme="dark"] .load-notice-backdrop{background:rgba(2,6,23,.6)}
`;
      document.head.appendChild(style);
    };

    const ensureModal = () => {
      if (modal) return modal;
      ensureStyle();
      modal = document.createElement("div");
      modal.id = "loadNoticeModal";
      modal.className = "load-notice-modal";
      modal.setAttribute("aria-hidden", "true");
      modal.innerHTML = `
        <div class="load-notice-backdrop" data-load-notice-close></div>
        <div class="load-notice-panel" role="dialog" aria-live="polite" aria-modal="true">
          <button class="load-notice-close" type="button" data-load-notice-close>×</button>
          <div class="load-notice-title">站点状态提示</div>
          <div class="load-notice-message" data-load-notice-message></div>
          <div class="load-notice-actions">
            <button class="load-notice-btn" type="button" data-load-notice-close>知道了</button>
          </div>
        </div>
      `;
      modal.addEventListener("click", (event) => {
        if (event.target.closest("[data-load-notice-close]")) {
          hideNotice();
        }
      });
      document.body.appendChild(modal);
      return modal;
    };

    const showNotice = (message, allowAfterLoad = false) => {
      if ((!allowAfterLoad && loaded) || !message) return;
      const box = ensureModal();
      lastActive = document.activeElement;
      const target = box.querySelector("[data-load-notice-message]");
      if (target) target.textContent = message;
      box.classList.add("is-open");
      box.setAttribute("aria-hidden", "false");
      const focusTarget = box.querySelector("[data-load-notice-close]");
      if (focusTarget && typeof focusTarget.focus === "function") {
        focusTarget.focus({ preventScroll: true });
      }
    };

    const hideNotice = () => {
      if (!modal) return;
      if (document.activeElement && modal.contains(document.activeElement)) {
        try {
          document.activeElement.blur();
        } catch (error) {}
      }
      if (lastActive && typeof lastActive.focus === "function") {
        try {
          lastActive.focus({ preventScroll: true });
        } catch (error) {}
      }
      lastActive = null;
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
    };

    const onLoaded = () => {
      loaded = true;
      if (loadedAt === null) {
        if (typeof performance !== "undefined" && typeof performance.now === "function") {
          loadedAt = performance.now();
        } else {
          loadedAt = Date.now() - navStart;
        }
      }
      timers.forEach((timer) => clearTimeout(timer));
      hideNotice();
    };
    window.addEventListener("load", onLoaded, { once: true });
    if (document.readyState === "complete") {
      onLoaded();
    }

    const getLoadDuration = () => {
      if (typeof performance !== "undefined") {
        if (typeof performance.getEntriesByType === "function") {
          const entries = performance.getEntriesByType("navigation");
          if (entries && entries.length && entries[0] && entries[0].loadEventEnd) {
            return entries[0].loadEventEnd;
          }
        }
        if (
          performance.timing &&
          performance.timing.loadEventEnd &&
          performance.timing.navigationStart
        ) {
          const duration = performance.timing.loadEventEnd - performance.timing.navigationStart;
          if (duration > 0) return duration;
        }
      }
      if (loadedAt !== null && loadedAt !== undefined) return loadedAt;
      return null;
    };

    const buildNoticeCandidates = () => {
      const base = "/api/security/notice";
      const candidates = [base];
      const path = (window.location && window.location.pathname) || "/";
      const parts = String(path).split("/").filter(Boolean);
      if (parts.length) candidates.push(`/${parts[0]}${base}`);
      let dir = String(path).replace(/\/+$/, "");
      if (!dir) dir = "/";
      if (dir !== "/") candidates.push(`${dir}${base}`);
      return candidates;
    };

    const fetchNotice = async () => {
      const candidates = buildNoticeCandidates();
      for (const url of candidates) {
        try {
          const response = await fetch(url, { credentials: "same-origin" });
          if (!response.ok) continue;
          const payload = await response.json();
          if (payload && payload.code === 0) return payload.data;
        } catch (error) {
          continue;
        }
      }
      return null;
    };

    fetchNotice()
      .then((data) => {
        if (!data) return;
        const firstDelay = Number(data.first_delay_seconds || 0);
        const secondDelay = Number(data.second_delay_seconds || 0);
        const firstMessage = String(data.first_message || "").trim();
        const secondMessage = String(data.second_message || "").trim();

        const loadDuration = getLoadDuration();
        if (loaded && loadDuration !== null) {
          const firstMs = firstDelay * 1000;
          const secondMs = secondDelay * 1000;
          let message = "";
          if (secondDelay > 0 && secondMessage && loadDuration >= secondMs) {
            message = secondMessage;
          } else if (firstDelay > 0 && firstMessage && loadDuration >= firstMs) {
            message = firstMessage;
          }
          if (message) {
            showNotice(message, true);
          }
          return;
        }

        if (loaded) return;
        const elapsed = Date.now() - navStart;

        if (firstDelay > 0 && firstMessage) {
          const wait = Math.max(0, firstDelay * 1000 - elapsed);
          timers.push(setTimeout(() => showNotice(firstMessage), wait));
        }
        if (secondDelay > 0 && secondMessage) {
          const wait = Math.max(0, secondDelay * 1000 - elapsed);
          timers.push(setTimeout(() => showNotice(secondMessage), wait));
        }
      })
      .catch(() => {});
  };

  initLoadNotice();

  const API_BASE = "/api/frontend";
  const REQUEST_TIMEOUT = 12000;
  const state = {
    homeData: null,
    homeAt: 0,
    homePromise: null,
    routes: null,
    driveMap: {},
    drivePromise: null,
    searchIds: new Map(),
    lastSearchId: "",
    apiBase: "",
    apiBaseTried: false,
  };

  let site = namespace.site && typeof namespace.site === "object" ? namespace.site : {};
  let routes = window.__siteRoutes || (site && site.routes) || {};
  namespace.site = site;
  const HOME_CACHE_KEY = "btlm:home:" + (themeId || "default");
  const HOME_CACHE_TTL = 60 * 60 * 1000;

  function applyHomeData(data, ts) {
    if (!data || typeof data !== "object") return;
    state.homeData = data;
    state.homeAt = typeof ts === "number" && ts > 0 ? ts : Date.now();
    if (data.routes && typeof data.routes === "object") {
      state.routes = data.routes;
      routes = data.routes;
      namespace.routes = data.routes;
    }
    if (data.site && typeof data.site === "object") {
      site = data.site;
      namespace.site = site;
    }
    if (window.YDCore) {
      syncCoreMeta(window.YDCore);
    }
  }

  function readHomeCache() {
    if (typeof localStorage === "undefined") return null;
    try {
      const raw = localStorage.getItem(HOME_CACHE_KEY);
      if (!raw) return null;
      const cached = JSON.parse(raw);
      if (!cached || !cached.data) return null;
      if (cached.ts && Date.now() - cached.ts > HOME_CACHE_TTL) return null;
      return cached;
    } catch (err) {
      return null;
    }
  }

  function writeHomeCache(data) {
    if (typeof localStorage === "undefined") return;
    try {
      const payload = { ts: Date.now(), data };
      localStorage.setItem(HOME_CACHE_KEY, JSON.stringify(payload));
    } catch (err) {}
  }

  function loadInitialHome() {
    var prefetch = window.__homePrefetch && window.__homePrefetch.payload && window.__homePrefetch.payload.data;
    if (prefetch) {
      var ts = window.__homePrefetch.ts;
      applyHomeData(prefetch, ts);
      return;
    }
    var cached = readHomeCache();
    if (cached && cached.data) {
      applyHomeData(cached.data, cached.ts);
    }
  }

  loadInitialHome();
  function ensureThemeStyles() {
    try {
      var root = document.documentElement;
      if (!root || !window.getComputedStyle) return;
      var styles = window.getComputedStyle(root);
      if (!styles) return;
      var brand = styles.getPropertyValue("--brand-1") || styles.getPropertyValue("--el-color-primary");
      if (brand && String(brand).trim()) return;
      var head = document.head || document.body || document.documentElement;
      if (!head) return;
      if (!document.querySelector('link[data-fallback="element-plus"]')) {
        var link1 = document.createElement("link");
        link1.rel = "stylesheet";
        link1.href = "/themes/btlm/vendor/element-plus.css?v=20260205-04";
        link1.setAttribute("data-fallback", "element-plus");
        head.appendChild(link1);
      }
      if (!document.querySelector('link[data-fallback="theme-style"]')) {
        var link2 = document.createElement("link");
        link2.rel = "stylesheet";
        link2.href = "/themes/btlm/style.css?v=20260205-04";
        link2.setAttribute("data-fallback", "theme-style");
        head.appendChild(link2);
      }
    } catch (err) {}
  }

  function scheduleStyleFallback() {
    ensureThemeStyles();
    setTimeout(ensureThemeStyles, 600);
    setTimeout(ensureThemeStyles, 1500);
  }
  scheduleStyleFallback();

  const diskLabelMap = {
    aliyun: "\u963f\u91cc\u4e91\u76d8",
    baidu: "\u767e\u5ea6\u7f51\u76d8",
    quark: "\u5938\u514b\u7f51\u76d8",
    uc: "UC\u7f51\u76d8",
    xunlei: "\u8fc5\u96f7\u7f51\u76d8",
    tianyiyun: "\u5929\u7ffc\u4e91\u76d8",
    weiyun: "\u5fae\u4e91",
    lanzou: "\u84dd\u594f\u4e91",
    ctfile: "\u57ce\u901a\u7f51\u76d8",
    caiyun: "\u548c\u5f69\u4e91",
    kuaitu: "\u5feb\u5154\u7f51\u76d8",
    "115": "115\u7f51\u76d8",
    "123": "123\u7f51\u76d8",
  };

  function buildApiBaseCandidates() {
    const candidates = [API_BASE];
    const path = (window.location && window.location.pathname) || "/";
    const parts = String(path || "").split("/").filter(Boolean);
    if (parts.length) {
      candidates.push(`/${parts[0]}${API_BASE}`);
    }
    let dir = String(path || "").replace(/\/+$/, "");
    if (!dir) dir = "/";
    if (dir !== "/") {
      const byDir = `${dir}${API_BASE}`;
      if (!candidates.includes(byDir)) candidates.push(byDir);
    }
    return candidates;
  }

  function resolveApiPath(path) {
    const base = state.apiBase || API_BASE;
    if (base === API_BASE) return path;
    if (path.startsWith(API_BASE)) {
      return base + path.slice(API_BASE.length);
    }
    return path;
  }

  async function retryWithDerivedBase(path, method, body) {
    if (!state.apiBaseCandidates) {
      state.apiBaseCandidates = buildApiBaseCandidates();
      state.apiBaseIndex = 0;
    }
    const currentBase = state.apiBase || API_BASE;
    let idx = state.apiBaseCandidates.indexOf(currentBase);
    if (idx < 0) idx = state.apiBaseIndex || 0;
    const next = state.apiBaseCandidates[idx + 1];
    if (!next || next === currentBase) return null;
    state.apiBase = next;
    state.apiBaseIndex = idx + 1;
    const resolved = resolveApiPath(path);
    if (typeof fetch !== "function") {
      return apiRequestWithXHR(method, resolved, body);
    }
    const res = await fetchWithTimeout(resolved, {
      method,
      headers: method === "GET" ? { Accept: "application/json" } : { "Content-Type": "application/json", Accept: "application/json" },
      body: method === "GET" ? undefined : JSON.stringify(body || {}),
      cache: "no-store",
    });
    return parseJSONResponse(res);
  }

  function isObject(value) {
    return value && typeof value === "object";
  }

  function normalizeSuffix(value) {
    let suffix = String(value || "").trim();
    if (!suffix) return "";
    if (suffix === "html") suffix = ".html";
    if (suffix === "htm") suffix = ".htm";
    if (suffix[0] !== ".") suffix = `.${suffix}`;
    return suffix;
  }

  function normalizeRoutePrefix(value, fallback) {
    let route = String(value || "").trim();
    if (!route) route = String(fallback || "").trim();
    if (!route) return "/";
    if (!route.startsWith("/")) route = `/${route}`;
    if (!route.endsWith("/")) route += "/";
    return route;
  }

  function normalizeSearchRoute(value, fallback) {
    let route = String(value || "").trim();
    if (!route) route = String(fallback || "").trim();
    if (!route) return "/";
    if (!route.startsWith("/")) route = `/${route}`;
    return route;
  }

  function shouldUseNewSearchRoute(routeInfo) {
    if (!routeInfo || typeof routeInfo !== "object") return false;
    return Boolean(routeInfo.enable_new_route || routeInfo.enableNewRoute || routeInfo.enableNewSearchRoute);
  }

  function matchRoute(pathname, routePrefix, suffix) {
    const path = String(pathname || "");
    const route = normalizeRoutePrefix(routePrefix, "/");
    if (!path.startsWith(route)) return "";
    let rest = path.slice(route.length);
    const normalizedSuffix = normalizeSuffix(suffix);
    if (normalizedSuffix && rest.toLowerCase().endsWith(normalizedSuffix.toLowerCase())) {
      rest = rest.slice(0, -normalizedSuffix.length);
    }
    rest = rest.replace(/^\/+/, "").replace(/\/+$/, "");
    return rest;
  }

  function parseSearchKeywordFromPath(routeInfo) {
    if (!shouldUseNewSearchRoute(routeInfo)) return "";
    const route = normalizeRoutePrefix(routeInfo.search_route || routeInfo.search || "/search/", "/search/");
    const suffix = normalizeSuffix(routeInfo.route_suffix || routeInfo.suffix || "");
    const pathname = (window.location && window.location.pathname) || "";
    if (!pathname || !pathname.startsWith(route)) return "";
    let slug = pathname.slice(route.length);
    if (suffix && slug.toLowerCase().endsWith(suffix.toLowerCase())) {
      slug = slug.slice(0, -suffix.length);
    }
    slug = slug.replace(/^\/+/, "").replace(/\/+$/, "");
    if (!slug) return "";
    try {
      return decodeURIComponent(slug);
    } catch (err) {
      return slug;
    }
  }

  function getRoutes() {
    if (state.routes && typeof state.routes === "object") return state.routes;
    if (routes && typeof routes === "object") return routes;
    if (site && site.routes && typeof site.routes === "object") return site.routes;
    if (namespace.routes && typeof namespace.routes === "object") return namespace.routes;
    return {};
  }

  function syncCoreMeta(core) {
    if (!core) return;
    core.site = site;
    core.routes = getRoutes();
    core.themeId = themeId;
  }

  function buildSearchUrl(keyword) {
    const routeInfo = getRoutes();
    const safeKeyword = String(keyword || "").trim();
    if (shouldUseNewSearchRoute(routeInfo)) {
      const prefix = normalizeRoutePrefix(routeInfo.search_route || routeInfo.search || "/search/", "/search/");
      const suffix = normalizeSuffix(routeInfo.route_suffix || routeInfo.suffix || "");
      if (!safeKeyword) {
        let base = prefix;
        if (suffix) {
          base = base.replace(/\/$/, "") + suffix;
        } else if (base.length > 1) {
          base = base.replace(/\/+$/, "");
        }
        return base || "/";
      }
      const encoded = encodeURIComponent(safeKeyword);
      let path = `${prefix}${encoded}`;
      if (suffix) path += suffix;
      return path;
    }
    let route = routeInfo.search_route || routeInfo.search || "";
    if (!route) {
      const currentPath = (window.location && window.location.pathname) || "/";
      route = currentPath || "/";
    }
    route = normalizeSearchRoute(route, "/");
    const suffix = normalizeSuffix(routeInfo.route_suffix || routeInfo.suffix || "");
    if (suffix) {
      route = route.replace(/\/$/, "") + suffix;
    } else if (route.length > 1) {
      route = route.replace(/\/+$/, "");
    }
    if (!safeKeyword) return route || "/";
    return buildUrlWithParams(route, { q: safeKeyword });
  }

  function buildDetailUrl(item) {
    if (item && (item.detail_url || item.detailURL)) {
      return item.detail_url || item.detailURL;
    }
    const id = item && (item.id || item.ID || item.resource_id);
    if (!id) return "";
    const routeInfo = getRoutes();
    const useNewRoute = Boolean(
      routeInfo.enable_new_route || routeInfo.enableNewRoute || routeInfo.enableNewDetailRoute
    );
    if (!useNewRoute) {
      const params = { id };
      const source = item && (item.source || item.Source || "");
      if (source && String(source).toLowerCase() !== "resource") {
        params.source = source;
      }
      return buildUrlWithParams("/detail.html", params);
    }
    const prefix = normalizeRoutePrefix(routeInfo.detail_route || routeInfo.detail || "/detail/", "/detail/");
    const suffix = normalizeSuffix(routeInfo.route_suffix || routeInfo.suffix || "");
    return `${prefix}${encodeURIComponent(id)}${suffix}`;
  }

  function buildRecentUrl() {
    const routeInfo = getRoutes();
    let route = routeInfo.recent_route || routeInfo.recent || "/recent/";
    route = normalizeRoutePrefix(route, "/recent/");
    const suffix = normalizeSuffix(routeInfo.route_suffix || routeInfo.suffix || "");
    if (suffix) {
      route = route.replace(/\/$/, "") + suffix;
    }
    return route;
  }

  function parsePage() {
    const queryID = getQuery("id") || getQuery("detail");
    if (queryID) {
      return { page: "detail", id: queryID };
    }
    const pathname = window.location.pathname || "/";
    const lower = pathname.toLowerCase();
    if (lower.includes("filter") || lower.includes("rank")) {
      return { page: "rank" };
    }
    const routeInfo = getRoutes();
    const suffix = routeInfo.route_suffix || routeInfo.suffix || "";
    const detailID = matchRoute(pathname, routeInfo.detail_route || routeInfo.detail || "/detail/", suffix);
    if (detailID) {
      return { page: "detail", id: detailID };
    }
    return { page: "search" };
  }

  function getQuery(name) {
    const key = String(name || "");
    if (!key) return "";
    const search = (window.location && window.location.search) || "";
    if (typeof URLSearchParams !== "undefined") {
      try {
        const params = new URLSearchParams(search);
        return params.get(key) || "";
      } catch (err) {
        // ignore
      }
    }
    const query = search.replace(/^\?/, "");
    if (!query) return "";
    const parts = query.split("&");
    for (let i = 0; i < parts.length; i += 1) {
      const pair = parts[i];
      if (!pair) continue;
      const eq = pair.indexOf("=");
      const rawKey = eq >= 0 ? pair.slice(0, eq) : pair;
      if (!rawKey) continue;
      const decodedKey = decodeURIComponent(rawKey.replace(/\+/g, " "));
      if (decodedKey !== key) continue;
      const rawValue = eq >= 0 ? pair.slice(eq + 1) : "";
      return decodeURIComponent(rawValue.replace(/\+/g, " "));
    }
    return "";
  }

  function getSearchKeyword() {
    const routeInfo = getRoutes();
    const fromPath = parseSearchKeywordFromPath(routeInfo);
    if (fromPath) return fromPath;
    return getQuery("q") || "";
  }

  function parseJSONText(text, ok, status, statusText) {
    if (!text) {
      return {
        code: ok ? 1005 : status,
        message: ok ? "\u670d\u52a1\u54cd\u5e94\u4e3a\u7a7a\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" : (statusText || "\u670d\u52a1\u5f02\u5e38"),
      };
    }
    try {
      return JSON.parse(text);
    } catch (err) {
      return { code: 1005, message: "\u670d\u52a1\u54cd\u5e94\u5f02\u5e38\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" };
    }
  }

  function isJsonContentType(value) {
    if (!value) return false;
    return /application\/json|text\/json|application\/.+\+json/i.test(value);
  }

  function looksLikeHtml(text) {
    if (!text) return false;
    return /<!doctype html|<html[\s>]/i.test(text);
  }

  async function parseJSONResponse(res) {
    const text = await res.text();
    return parseJSONText(text, res.ok, res.status, res.statusText);
  }

  function fetchWithTimeout(url, options) {
    if (typeof fetch !== "function") {
      return Promise.reject(new Error("fetch not supported"));
    }
    const timeout = REQUEST_TIMEOUT;
    if (!timeout || timeout <= 0) {
      return fetch(url, options || {});
    }
    if (typeof AbortController === "function") {
      const controller = new AbortController();
      const timer = setTimeout(() => controller.abort(), timeout);
      const opts = Object.assign({}, options || {}, { signal: controller.signal });
      return fetch(url, opts).finally(() => clearTimeout(timer));
    }
    return Promise.race([
      fetch(url, options || {}),
      new Promise((_, reject) => setTimeout(() => reject(new Error("timeout")), timeout)),
    ]);
  }
  function serializeParams(params) {
    if (!params || typeof params !== "object") return "";
    const parts = [];
    Object.keys(params).forEach((key) => {
      if (!Object.prototype.hasOwnProperty.call(params, key)) return;
      const value = params[key];
      if (value === undefined || value === null || value === "") return;
      parts.push(encodeURIComponent(String(key)) + "=" + encodeURIComponent(String(value)));
    });
    return parts.join("&");
  }

  function buildUrlWithParams(path, params) {
    const query = serializeParams(params);
    if (!query) return path;
    return path + (path.includes("?") ? "&" : "?") + query;
  }

  function apiRequestWithXHR(method, path, body) {
    return new Promise((resolve) => {
      const xhr = new XMLHttpRequest();
      xhr.open(method, path, true);
      xhr.timeout = REQUEST_TIMEOUT || 0;
      xhr.setRequestHeader("Accept", "application/json");
      if (method !== "GET") {
        xhr.setRequestHeader("Content-Type", "application/json");
      }
      xhr.onreadystatechange = () => {
        if (xhr.readyState !== 4) return;
        const ok = xhr.status >= 200 && xhr.status < 300;
        const text = xhr.responseText || "";
        const parsed = parseJSONText(text, ok, xhr.status, xhr.statusText);
        if (xhr.status === 404 && path.startsWith(API_BASE)) {
          retryWithDerivedBase(path, method, body).then((retry) => {
            if (retry) resolve(retry);
            else resolve(parsed);
          });
          return;
        }
        if (path.startsWith(API_BASE) && parsed && parsed.code === 1005) {
          const contentType = xhr.getResponseHeader ? xhr.getResponseHeader("Content-Type") : "";
          if (looksLikeHtml(text) || (contentType && !isJsonContentType(contentType))) {
            retryWithDerivedBase(path, method, body).then((retry) => {
              if (retry) resolve(retry);
              else resolve(parsed);
            });
            return;
          }
        }
        resolve(parsed);
      };
      xhr.onerror = () => {
        if (path.startsWith(API_BASE)) {
          retryWithDerivedBase(path, method, body).then((retry) => {
            if (retry) resolve(retry);
            else resolve({ code: 1005, message: "\u7f51\u7edc\u8bf7\u6c42\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" });
          });
          return;
        }
        resolve({ code: 1005, message: "\u7f51\u7edc\u8bf7\u6c42\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" });
      };
      xhr.ontimeout = () => {
        if (path.startsWith(API_BASE)) {
          retryWithDerivedBase(path, method, body).then((retry) => {
            if (retry) resolve(retry);
            else resolve({ code: 1005, message: "\u7f51\u7edc\u8bf7\u6c42\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" });
          });
          return;
        }
        resolve({ code: 1005, message: "\u7f51\u7edc\u8bf7\u6c42\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u91cd\u8bd5" });
      };
      xhr.send(body ? JSON.stringify(body) : null);
    });
  }

  async function apiGet(path) {
    if (typeof fetch !== "function") {
      return apiRequestWithXHR("GET", resolveApiPath(path));
    }
    try {
      const resolved = resolveApiPath(path);
      const res = await fetchWithTimeout(resolved, { headers: { Accept: "application/json" }, cache: "no-store" });
      const text = await res.text();
      const parsed = parseJSONText(text, res.ok, res.status, res.statusText);
      if (path.startsWith(API_BASE)) {
        if (res.status === 404) {
          const retry = await retryWithDerivedBase(path, "GET");
          if (retry) return retry;
        }
        if (parsed && parsed.code === 1005) {
          const contentType = res.headers && res.headers.get ? res.headers.get("content-type") : "";
          if (looksLikeHtml(text) || (contentType && !isJsonContentType(contentType))) {
            const retry = await retryWithDerivedBase(path, "GET");
            if (retry) return retry;
          }
        }
      }
      return parsed;
    } catch (err) {
      return apiRequestWithXHR("GET", resolveApiPath(path));
    }
  }

  async function apiPost(path, body) {
    if (typeof fetch !== "function") {
      return apiRequestWithXHR("POST", resolveApiPath(path), body || {});
    }
    try {
      const resolved = resolveApiPath(path);
      const res = await fetchWithTimeout(resolved, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify(body || {}),
      });
      const text = await res.text();
      const parsed = parseJSONText(text, res.ok, res.status, res.statusText);
      if (path.startsWith(API_BASE)) {
        if (res.status === 404) {
          const retry = await retryWithDerivedBase(path, "POST", body || {});
          if (retry) return retry;
        }
        if (parsed && parsed.code === 1005) {
          const contentType = res.headers && res.headers.get ? res.headers.get("content-type") : "";
          if (looksLikeHtml(text) || (contentType && !isJsonContentType(contentType))) {
            const retry = await retryWithDerivedBase(path, "POST", body || {});
            if (retry) return retry;
          }
        }
      }
      return parsed;
    } catch (err) {
      return apiRequestWithXHR("POST", resolveApiPath(path), body || {});
    }
  }

  async function fetchHome(force) {
    const now = Date.now();
    if (!force && state.homeData) {
      if (now - state.homeAt < 10000) {
        return { code: 0, data: state.homeData };
      }
      if (!state.homePromise) {
        let url = API_BASE + "/home";
        if (themeId) {
          url = buildUrlWithParams(url, { theme: themeId });
        }
        state.homePromise = apiGet(url)
          .then((res) => {
            if (res && res.code === 0 && res.data) {
              applyHomeData(res.data, Date.now());
              writeHomeCache(res.data);
            }
            return res;
          })
          .catch((err) => ({ code: 1005, message: err && err.message ? err.message : "request failed" }))
          .finally(() => {
            state.homePromise = null;
          });
      }
      return { code: 0, data: state.homeData, cached: true };
    }
    if (state.homePromise) return state.homePromise;
    let url = API_BASE + "/home";
    if (themeId) {
      url = buildUrlWithParams(url, { theme: themeId });
    }
    state.homePromise = apiGet(url)
      .then((res) => {
        if (res && res.code === 0 && res.data) {
          applyHomeData(res.data, Date.now());
          writeHomeCache(res.data);
        }
        return res;
      })
      .catch((err) => ({ code: 1005, message: err && err.message ? err.message : "request failed" }))
      .finally(() => {
        state.homePromise = null;
      });
    return state.homePromise;
  }

  async function fetchDrives(force) {
    if (!force && state.drivePromise) return state.drivePromise;
    if (!force && state.driveMap && Object.keys(state.driveMap).length > 0) {
      return { code: 0, data: { drives: Object.keys(state.driveMap).map((key) => ({ type: key, name: state.driveMap[key] })) } };
    }
    state.drivePromise = apiGet(API_BASE + "/drives")
      .then((res) => {
        if (res && res.code === 0) {
          const items = (res.data && (res.data.drives || res.data.items)) || [];
          state.driveMap = {};
          items.forEach((item) => {
            if (!item || !item.type) return;
            state.driveMap[String(item.type).trim().toLowerCase()] = item.name || item.type;
          });
        }
        return res;
      })
      .finally(() => {
        state.drivePromise = null;
      });
    return state.drivePromise;
  }

  async function fetchBlockedKeywords() {
    const params = {};
    if (themeId) params.theme = themeId;
    return apiGet(buildUrlWithParams(API_BASE + "/keywords/blocked", params));
  }

  function diskLabel(value) {
    const key = String(value || "").trim().toLowerCase();
    if (!key) return "\u672a\u77e5";
    if (state.driveMap && state.driveMap[key]) return state.driveMap[key];
    return diskLabelMap[key] || key.toUpperCase();
  }

  function isMobile() {
    return /Android|iPhone|iPad|Mobile/i.test(navigator.userAgent || "");
  }

  async function search(keyword, limit, offset, diskType) {
    const params = { q: keyword || "" };
    if (themeId) params.theme = themeId;
    if (diskType) params.drive = diskType;
    if (limit) params.limit = String(limit);
    const res = await apiGet(buildUrlWithParams(API_BASE + "/search", params));
    if (!res || res.code !== 0) return res;
    const data = res.data || {};
    const list = data.list || data.items || [];
    const counts = data.counts || {};
    const total = data.total || data.total_all || (counts.local || 0) + (counts.tg || 0) + (counts.web || 0) || list.length;
    const searchId = data.search_id || data.searchId || data.searchID || "";
    return {
      code: 0,
      data: {
        items: list,
        total,
        counts,
        search_id: searchId,
        searchId,
        complete: data.complete,
        search_stats: data.search_stats,
      },
    };
  }

  async function searchPoll(searchID, limit) {
    if (!searchID) return { code: 1, message: "invalid search id" };
    const params = { id: searchID };
    if (themeId) params.theme = themeId;
    if (limit) params.limit = String(limit);
    const res = await apiGet(buildUrlWithParams(API_BASE + "/search/poll", params));
    if (!res || res.code !== 0) return res;
    const data = res.data || {};
    const list = data.list || data.items || [];
    const counts = data.counts || {};
    const total = data.total || data.total_all || (counts.local || 0) + (counts.tg || 0) + (counts.web || 0) || list.length;
    const searchId = data.search_id || data.searchId || data.searchID || searchID;
    return {
      code: 0,
      data: {
        items: list,
        total,
        counts,
        search_id: searchId,
        searchId,
        complete: data.complete,
        search_stats: data.search_stats,
      },
    };
  }

  async function fetchRecent(limit, useSiteId = true, diskType = "", source = "", dateRange = "", withTotalAll = true) {
    const params = {
      page: 1,
      page_size: String(limit || 10),
    };
    if (diskType) params.drive = diskType;
    const res = await apiGet(buildUrlWithParams(API_BASE + "/recent", params));
    if (!res || res.code !== 0) return res;
    const data = res.data || {};
    return {
      code: 0,
      data: {
        items: data.list || [],
        total: data.total || 0,
        total_all: data.total || 0,
      },
    };
  }

  async function fetchResource(id) {
    if (!id) return { code: 1002, message: "id required" };
    const raw = String(id || "").trim();
    if (!raw) return { code: 1002, message: "id required" };
    let resolvedID = raw;
    let source = "";
    if (!/^\d+$/.test(raw)) {
      const res = await apiGet(buildUrlWithParams(API_BASE + "/resolve", { slug: raw }));
      if (!res || res.code !== 0) return res;
      resolvedID = (res.data && res.data.id) || "";
      source = (res.data && res.data.source) || "";
      if (!resolvedID) return { code: 1004, message: "resource not found" };
    }
    if (source === "tg") {
      return apiGet(`${API_BASE}/tg/resources/${encodeURIComponent(resolvedID)}`);
    }
    return apiGet(`${API_BASE}/resources/${encodeURIComponent(resolvedID)}`);
  }

  async function fetchTGImageProxy() {
    return apiGet(API_BASE + "/tg/image-proxy");
  }

  async function transfer(linkOrPayload, id) {
    let payload = {};
    if (isObject(linkOrPayload)) {
      payload = { ...linkOrPayload };
    } else {
      payload.share_link = linkOrPayload || "";
    }
    if (id && !payload.resource_id) payload.resource_id = id;
    if (payload.driveType && !payload.drive_type) payload.drive_type = payload.driveType;
    if (payload.shareLink && !payload.share_link) payload.share_link = payload.shareLink;
    if (payload.shareCode && !payload.share_code) payload.share_code = payload.shareCode;
    return apiPost(API_BASE + "/transfer", payload);
  }

  async function resourceCheck(payload) {
    const body = {};
    if (payload && typeof payload === "object") {
      if (payload.drive_type || payload.driveType) body.drive_type = payload.drive_type || payload.driveType;
      if (payload.share_link || payload.shareLink) body.share_link = payload.share_link || payload.shareLink;
      if (payload.share_code || payload.shareCode) body.share_code = payload.share_code || payload.shareCode;
    }
    return apiPost(API_BASE + "/resource-check", body);
  }

  async function fetchSeriesRank(channel, limit, offset, all) {
    const params = {};
    if (channel) params.channel = channel;
    const fetchAll = Boolean(all) || Number(limit) <= 0;
    if (fetchAll) {
      params.rank_type = "all";
    }
    if (limit) params.limit = String(limit);
    const res = await apiGet(buildUrlWithParams(API_BASE + "/ranking", params));
    if (!res || res.code !== 0) return res;
    const data = res.data || {};
    return {
      code: 0,
      data: {
        items: data.list || [],
        date: data.date || "",
      },
    };
  }

  async function fetchSearchStats(options) {
    const res = await fetchHome();
    if (!res || res.code !== 0 || !res.data) return res;
    const stats = res.data.search_stats || res.data.searchStats || {};
    const today = Number(stats.today_count || stats.today || stats.todayCount || 0);
    const total = Number(stats.total_count || stats.total || stats.totalCount || 0);
    return { code: 0, data: { today, total, raw: stats } };
  }

  async function fetchCaptcha() {
    return apiGet("/api/security/captcha");
  }

  async function submitDemand(payload) {
    const body = payload && typeof payload === "object" ? payload : {};
    const request = {
      title: body.title || "",
      description: body.content || body.description || "",
      contact: body.contact || body.name || "",
      category: body.category || "",
      drive_type: body.drive_type || body.driveType || "",
    };
    return apiPost(API_BASE + "/submissions/demands", request);
  }

  async function submitResource(payload) {
    const body = payload && typeof payload === "object" ? payload : {};
    const links = String(body.links || body.link || "").split(/\r?\n/).map((text) => text.trim()).filter(Boolean);
    const request = {
      title: body.title || links[0] || "资源提交",
      link: links[0] || "",
      contact: body.name || body.contact || "",
      description: body.description || links.slice(1).join("\n"),
      category: body.category || "",
      drive_type: body.drive_type || body.driveType || "",
    };
    return apiPost(API_BASE + "/submissions/resources", request);
  }

  function formatTime(value) {
    if (!value) return "--";
    const text = String(value).trim();
    if (!text) return "--";
    if (text.startsWith("0001-01-01")) {
      const now = new Date();
      const pad = (num) => String(num).padStart(2, "0");
      return (
        now.getFullYear() +
        "-" +
        pad(now.getMonth() + 1) +
        "-" +
        pad(now.getDate()) +
        " " +
        pad(now.getHours()) +
        ":" +
        pad(now.getMinutes())
      );
    }
    const match = text.match(/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2})/);
    if (match) return match[1] + " " + match[2];
    return text.replace("T", " ").replace("Z", "");
  }

  function buildTags(items, limit) {
    const out = [];
    const seen = new Set();
    (items || []).forEach((item) => {
      const text = String(item.title || item.name || "").replace(/\s+/g, " ").trim();
      if (!text) return;
      const parts = text.split(/[\s/|?]/);
      parts.forEach((part) => {
        if (part.length < 2) return;
        if (seen.has(part)) return;
        seen.add(part);
        out.push(part);
      });
    });
    return limit ? out.slice(0, limit) : out;
  }

  async function loadHotTags(fallbackTags, limit) {
    const fallback = Array.isArray(fallbackTags) ? fallbackTags : [];
    const tagLimit = typeof limit === "number" && limit > 0 ? limit : 0;
    try {
      const home = await fetchHome();
      if (home && home.code === 0 && home.data) {
        const words = home.data.hot_keywords || home.data.hotKeywords || [];
        if (Array.isArray(words) && words.length) {
          return tagLimit ? words.slice(0, tagLimit) : words;
        }
      }
    } catch (err) {
      // ignore
    }
    try {
      const data = await fetchRecent(12);
      if (data && data.code === 0) {
        const tags = buildTags((data.data && data.data.items) || [], tagLimit);
        if (tags.length) return tags;
      }
    } catch (err) {
      // ignore
    }
    return tagLimit ? fallback.slice(0, tagLimit) : fallback;
  }
  function getHomeHotKeywords(limit) {
    const tagLimit = typeof limit === "number" && limit > 0 ? limit : 0;
    const home = state && state.homeData ? state.homeData : null;
    const words = home && (home.hot_keywords || home.hotKeywords);
    if (Array.isArray(words) && words.length) {
      return tagLimit ? words.slice(0, tagLimit) : words.slice();
    }
    return [];
  }

  let netdiskTypes = null;
  async function loadNetdiskTypes(force) {
    if (!force && Array.isArray(netdiskTypes)) return netdiskTypes;
    const res = await fetchDrives();
    if (res && res.code === 0) {
      const items = (res.data && (res.data.drives || res.data.items)) || [];
      netdiskTypes = items
        .map((item) => String((item && item.type) || item || "").trim().toLowerCase())
        .filter(Boolean);
    } else {
      netdiskTypes = [];
    }
    return netdiskTypes;
  }

  const transferableTypes = new Set(["quark", "baidu", "uc", "xunlei"]);
  function canTransferDisk(diskType) {
    const key = String(diskType || "").trim().toLowerCase();
    if (!key) return false;
    if (!transferableTypes.has(key)) return false;
    if (!Array.isArray(netdiskTypes) || netdiskTypes.length === 0) return true;
    return netdiskTypes.includes(key);
  }

  window.YDCore = {
    site,
    routes: getRoutes(),
    themeId,
    buildSearchUrl,
    buildDetailUrl,
    buildRecentUrl,
    parsePage,
    getQuery,
    getSearchKeyword,
    search,
    searchPoll,
    fetchRecent,
    fetchResource,
    fetchTGImageProxy,
    transfer,
    resourceCheck,
    loadNetdiskTypes,
    canTransferDisk,
    fetchSeriesRank,
    fetchSearchStats,
    fetchCaptcha,
    submitDemand,
    submitResource,
    formatTime,
    diskLabel,
    getHomeHotKeywords,
    isMobile,
    fetchHome,
    fetchDrives,
    fetchBlockedKeywords,
  };
})();

const VueRuntime = window.Vue || Vue;
const ElementPlusRuntime = window.ElementPlus || null;
const { createApp, ref, reactive, computed, onMounted, nextTick, watch } = VueRuntime || {};
const ElMessage =
  (ElementPlusRuntime && ElementPlusRuntime.ElMessage) ||
  {
    success: (msg) => window && window.console && console.log(msg),
    error: (msg) => window && window.console && console.error(msg),
    warning: (msg) => window && window.console && console.warn(msg),
    info: (msg) => window && window.console && console.info(msg),
  };
const core = window.YDCore || {};

const fallbackTags = [];
const rankTypes = [
  { key: "hot", label: "热搜榜", tone: "hot" },
  { key: "new", label: "新片榜", tone: "new" },
  { key: "good", label: "好评榜", tone: "good" },
];
const rankCategories = [
  { key: "short", label: "短剧" },
  { key: "movie", label: "电影" },
  { key: "tv", label: "电视剧" },
  { key: "anime", label: "动漫" },
  { key: "variety", label: "综艺" },
];
const rankFilterCategories = [{ key: "", label: "全部" }, ...rankCategories];
const rankAreaOptions = ["全部", "内地", "中国香港", "中国台湾", "美国", "韩国", "日本", "欧洲", "印度", "泰国", "丹麦", "英国", "其他"];
const rankYearOptions = ["全部", "即将上线", "2026", "2025", "2024", "2023", "2022", "2021", "10年代", "00年代", "更早"];
const rankGenreFallback = [
  "喜剧",
  "动画",
  "动作",
  "爱情",
  "恐怖",
  "战争",
  "惊悚",
  "枪战",
  "科幻",
  "犯罪",
  "悬疑",
  "奇幻",
  "剧情",
  "青春",
  "冒险",
  "家庭",
  "少儿",
  "警匪",
  "历史",
  "武侠",
  "伦理",
  "灾难",
  "传记",
  "运动",
  "音乐",
  "魔幻",
  "歌舞",
  "戏曲",
  "玄幻",
  "悲剧",
  "史诗",
  "西部",
  "其他",
];

const diskIconMap = {
  aliyun: "aliyun",
  baidu: "baidu",
  quark: "quark",
  uc: "uc",
  xunlei: "xunlei",
  tianyiyun: "tianyiyun",
  weiyun: "weiyun",
  lanzou: "lanzou",
  ctfile: "ctfile",
  caiyun: "caiyun",
  kuaitu: "kuaitu",
  "115": "115",
  "123": "123",
};
const posterImgRe = /<img[^>]+src=['"]([^'"]+)/i;
const posterUrlRe = /https?:\/\/[^\s"'<>]+?\.(?:jpg|jpeg|png|webp|gif)(?:\?[^\\s"'<>]+)?/i;

createApp({
  setup() {
    const scheduleIdle = (task, timeout = 1200) => {
      if (typeof requestIdleCallback === "function") {
        let done = false;
        requestIdleCallback(() => {
          done = true;
          task();
        }, { timeout });
        setTimeout(() => {
          if (!done) {
            task();
          }
        }, timeout + 200);
        return;
      }
      setTimeout(task, 300);
    };
    const scheduleAfterPaint = (task) => {
      if (typeof requestAnimationFrame === "function") {
        requestAnimationFrame(() => requestAnimationFrame(task));
        return;
      }
      setTimeout(task, 0);
    };

    const cachePrefix = (() => {
      const site = (core && core.site) || {};
      const host = (window.location && window.location.host) || "default";
      const scope = String(site.id || site.name || "").trim();
      return `tpl-grid:${host}${scope ? `:${scope}` : ""}:`;
    })();
    const cacheTTL = {
      hotTags: 30 * 60 * 1000,
      recent: 2 * 60 * 1000,
      stats: 5 * 60 * 1000,
      rankFast: 30 * 60 * 1000,
      detailRank: 30 * 60 * 1000,
      blockedKeywords: 5 * 60 * 1000,
    };
    function buildCacheKey(suffix) {
      return `${cachePrefix}${suffix}`;
    }
    function readCache(key, ttl) {
      if (!key || typeof localStorage === "undefined") return null;
      try {
        const raw = localStorage.getItem(key);
        if (!raw) return null;
        const payload = JSON.parse(raw);
        if (!payload || typeof payload !== "object") return null;
        const ts = Number(payload.ts || 0);
        if (!ts || (ttl && Date.now() - ts > ttl)) {
          localStorage.removeItem(key);
          return null;
        }
        return payload.data;
      } catch (err) {
        return null;
      }
    }
    function readCacheEntry(key) {
      if (!key || typeof localStorage === "undefined") return null;
      try {
        const raw = localStorage.getItem(key);
        if (!raw) return null;
        const payload = JSON.parse(raw);
        if (!payload || typeof payload !== "object") return null;
        return { data: payload.data, ts: Number(payload.ts || 0) || 0 };
      } catch (err) {
        return null;
      }
    }

    function writeCache(key, data) {
      if (!key || typeof localStorage === "undefined") return;
      try {
        localStorage.setItem(key, JSON.stringify({ ts: Date.now(), data }));
      } catch (err) {
        // ignore
      }
    }

    const blockedKeywordState = {
      list: [],
      loaded: false,
      promise: null,
    };

    function normalizeBlockedKeywords(payload) {
      const data = payload && payload.data ? payload.data : payload;
      const list = Array.isArray(data && data.keywords)
        ? data.keywords
        : Array.isArray(data)
          ? data
          : [];
      return list
        .map((item) => String(item || "").trim())
        .filter(Boolean);
    }

    async function loadBlockedKeywords() {
      if (blockedKeywordState.loaded) return blockedKeywordState.list;
      if (blockedKeywordState.promise) return blockedKeywordState.promise;
      const cacheKey = buildCacheKey("blocked-keywords");
      blockedKeywordState.promise = (async () => {
        const cached = readCacheEntry(cacheKey);
        if (cached && Array.isArray(cached.data)) {
          blockedKeywordState.list = cached.data;
          blockedKeywordState.loaded = true;
          const stale =
            cacheTTL.blockedKeywords && cached.ts && Date.now() - cached.ts > cacheTTL.blockedKeywords;
          if (stale && core.fetchBlockedKeywords) {
            core.fetchBlockedKeywords()
              .then((res) => {
                const next = normalizeBlockedKeywords(res);
                blockedKeywordState.list = next;
                writeCache(cacheKey, next);
              })
              .catch(() => {});
          }
          return blockedKeywordState.list;
        }
        if (core.fetchBlockedKeywords) {
          const res = await core.fetchBlockedKeywords();
          if (res && res.code === 0) {
            blockedKeywordState.list = normalizeBlockedKeywords(res);
          } else if (res) {
            blockedKeywordState.list = normalizeBlockedKeywords(res);
          }
        }
        writeCache(cacheKey, blockedKeywordState.list);
        blockedKeywordState.loaded = true;
        return blockedKeywordState.list;
      })()
        .catch(() => {
          blockedKeywordState.list = [];
          blockedKeywordState.loaded = true;
          return blockedKeywordState.list;
        })
        .finally(() => {
          blockedKeywordState.promise = null;
        });
      return blockedKeywordState.promise;
    }

    function findBlockedKeyword(keyword, blockedList) {
      const text = String(keyword || "").trim();
      if (!text) return "";
      const haystack = text.toLowerCase();
      const list = Array.isArray(blockedList) ? blockedList : [];
      for (const item of list) {
        const needle = String(item || "").trim();
        if (!needle) continue;
        if (haystack.includes(needle.toLowerCase())) {
          return needle;
        }
      }
      return "";
    }

    async function validateSearchKeyword(keyword) {
      const blocked = await loadBlockedKeywords();
      const hit = findBlockedKeyword(keyword, blocked);
      if (hit) {
        ElMessage.error(`关键词包含违禁词“${hit}”，请更换`);
        return false;
      }
      return true;
    }

    const keyword = ref((core.getSearchKeyword && core.getSearchKeyword()) || (core.getQuery && core.getQuery("q")) || "");
    const results = ref([]);
    const total = ref(0);
    const loading = ref(false);
    const searched = ref(false);
    const searchComplete = ref(false);
    const view = ref("search");
    const hotTags = ref((core.getHomeHotKeywords && core.getHomeHotKeywords(0)) || []);
    const recentItems = ref([]);
    const recentTotal = ref(0);
    const recentLoading = ref(false);
    const recentDisk = ref("");
    const detailItem = ref(null);
    const detailLoading = ref(false);
    const detailError = ref("");
    const detailRankRows = ref([]);
    const detailRankLoading = ref(false);
    const detailRankError = ref("");
    const loadTime = ref("--");
    const searchToday = ref(0);
    const searchTotal = ref(0);
    const searchStatsLoaded = ref(false);
    const selectedDisk = ref("");
    const onlyValid = ref(false);
    const searchDialogOpen = ref(false);
    const initialQuery = String(keyword.value || "").trim();
    const deferBootTasks = initialQuery !== "";
    let bootExtrasQueued = false;
    function queueBootExtras(delay = 1500) {
      if (bootExtrasQueued) return;
      bootExtrasQueued = true;
      scheduleIdle(() => {
        loadHotTags();
        loadSearchStats();
      }, delay);
    }
    function parseBool(value) {
      if (value === true || value === 1) return true;
      if (value === false || value === 0) return false;
      if (typeof value === "string") {
        const text = value.trim().toLowerCase();
        if (["true", "yes", "on", "enable", "enabled", "1"].includes(text)) return true;
        if (["false", "no", "off", "disable", "disabled", "0"].includes(text)) return false;
      }
      return undefined;
    }
    function pickDefined() {
      for (var i = 0; i < arguments.length; i += 1) {
        var value = arguments[i];
        if (value !== undefined && value !== null) return value;
      }
      return undefined;
    }
    const autoCheckEnabled = computed(() => {
      const site = siteState.data || {};
      const raw = pickDefined(
        site.auto_check,
        site.autoCheck,
        site.autoCheckResult,
        site.enable_auto_check,
        site.enableAutoCheck
      );
      const parsed = parseBool(raw);
      return parsed === undefined ? false : parsed;
    });
    const diskOptions = computed(() => {
      const order = [
        "aliyun",
        "baidu",
        "quark",
        "uc",
        "xunlei",
        "tianyiyun",
        "weiyun",
        "lanzou",
        "ctfile",
        "caiyun",
        "kuaitu",
        "115",
        "123",
      ];
      return order.map((key) => ({
        key,
        label: core.diskLabel ? core.diskLabel(key) : key.toUpperCase(),
      }));
    });

    const demandOpen = ref(false);
    const demandLoading = ref(false);
    const demandForm = reactive({
      title: "",
      category: "",
      driveType: "",
      contact: "",
      description: "",
    });

    const submitOpen = ref(false);
    const submitLoading = ref(false);
    const submitForm = reactive({
      title: "",
      link: "",
      category: "",
      driveType: "",
      contact: "",
      description: "",
    });
    const submissionLoading = ref(false);
    const submissionCategories = ref([]);
    const submissionDrives = ref([]);
    const submitResourceMessage = ref("");
    const submitResourceMessageType = ref("info");
    const submitDemandMessage = ref("");
    const submitDemandMessageType = ref("info");

    const transferOpen = ref(false);
    const transferLoading = ref(false);
    const transferLink = ref("");
    const transferQr = ref("");
    const transferError = ref("");
    const transferQrError = ref("");
    const transferItem = ref(null);
    let qrLibPromise = null;
    let autoCheckSeq = 0;
    let globalSearchSeq = 0;
    const mobileMenuOpen = ref(false);

    const isDark = ref(false);
    const siteState = reactive({ data: (core.site && typeof core.site === "object") ? core.site : {} });
    const routesVersion = ref(0);
    function pickSiteField(siteValue, keys) {
      const site = siteValue || {};
      for (const key of keys) {
        const value = site[key];
        if (value !== undefined && value !== null && String(value).trim()) {
          return String(value).trim();
        }
      }
      return "";
    }
    function ensureMetaTag(attr, key) {
      const selector = attr === "name" ? `meta[name="${key}"]` : `meta[property="${key}"]`;
      let meta = document.querySelector(selector);
      if (!meta) {
        meta = document.createElement("meta");
        meta.setAttribute(attr, key);
        document.head.appendChild(meta);
      }
      return meta;
    }
    function applySiteMeta(siteValue) {
      if (typeof document === "undefined") return;
      const site = siteValue || {};
      const seo = site.seo || {};
      const title =
        pickSiteField(seo, ["title"]) ||
        pickSiteField(site, ["title", "site_title", "siteTitle", "name", "site_name", "siteName"]) ||
        document.title ||
        "";
      const description =
        pickSiteField(seo, ["description"]) ||
        pickSiteField(site, ["description", "site_description", "siteDescription"]) ||
        "";
      const keywords =
        pickSiteField(seo, ["keywords"]) ||
        pickSiteField(site, ["keywords", "site_keywords", "siteKeywords"]) ||
        "";
      const icon =
        pickSiteField(seo, ["icon", "logo", "image", "og_image", "ogImage"]) ||
        pickSiteField(site, ["icon", "logo", "favicon", "site_logo", "siteLogo", "site_favicon", "siteFavicon"]) ||
        "";
      if (title) {
        document.title = title;
        ensureMetaTag("property", "og:title").setAttribute("content", title);
        ensureMetaTag("property", "og:site_name").setAttribute("content", title);
      }
      if (description) {
        ensureMetaTag("name", "description").setAttribute("content", description);
        ensureMetaTag("property", "og:description").setAttribute("content", description);
      }
      if (keywords) {
        ensureMetaTag("name", "keywords").setAttribute("content", keywords);
      }
      if (icon) {
        ensureMetaTag("property", "og:image").setAttribute("content", icon);
        ensureMetaTag("name", "twitter:image").setAttribute("content", icon);
        let link = document.querySelector('link[rel="icon"]') || document.querySelector('link[rel="shortcut icon"]');
        if (!link) {
          link = document.createElement("link");
          link.setAttribute("rel", "icon");
          document.head.appendChild(link);
        }
        link.setAttribute("href", icon);
      }
    }
    function updateSiteState(next) {
      siteState.data = (next && typeof next === "object") ? next : {};
      applySiteMeta(siteState.data);
    }
    const siteName = computed(() => {
      const name = pickSiteField(siteState.data, ["name", "site_name", "siteName", "title", "site_title", "siteTitle"]);
      return name || "盘搜";
    });
    const siteLogo = computed(() => {
      const logo = pickSiteField(siteState.data, ["icon", "logo", "site_logo", "siteLogo", "favicon", "site_favicon", "siteFavicon"]);
      return logo || "";
    });
    const initialBoundary = [
      ["A", "\u963f"],
      ["B", "\u516b"],
      ["C", "\u5693"],
      ["D", "\u642d"],
      ["E", "\u86fe"],
      ["F", "\u53d1"],
      ["G", "\u5676"],
      ["H", "\u54c8"],
      ["J", "\u51fb"],
      ["K", "\u5580"],
      ["L", "\u5783"],
      ["M", "\u5988"],
      ["N", "\u62ff"],
      ["O", "\u54e6"],
      ["P", "\u556a"],
      ["Q", "\u671f"],
      ["R", "\u7136"],
      ["S", "\u6492"],
      ["T", "\u584c"],
      ["W", "\u6316"],
      ["X", "\u6614"],
      ["Y", "\u538b"],
      ["Z", "\u531d"],
    ];
    function chineseInitial(char) {
      if (!char) return "";
      for (let i = initialBoundary.length - 1; i >= 0; i -= 1) {
        if (char.localeCompare(initialBoundary[i][1], "zh") >= 0) {
          return initialBoundary[i][0];
        }
      }
      return "";
    }
    function buildSiteInitials(value) {
      const text = String(value || "").replace(/\s+/g, "");
      if (!text) return "LOGO";
      const out = [];
      for (const ch of text) {
        if (out.length >= 2) break;
        if (/[A-Za-z]/.test(ch)) {
          out.push(ch.toUpperCase());
          continue;
        }
        if (/[0-9]/.test(ch)) {
          out.push(ch);
          continue;
        }
        if (/[\u4e00-\u9fff]/.test(ch)) {
          const initial = chineseInitial(ch);
          if (initial) out.push(initial);
        }
      }
      return out.length ? out.join("") : "LOGO";
    }
    const siteInitials = computed(() => buildSiteInitials(siteName.value));
    const slogan = computed(() => {
      const site = siteState.data || {};
      const seo = site.seo || {};
      return (
        seo.title ||
        seo.description ||
        site.title ||
        site.description ||
        site.site_title ||
        site.siteTitle ||
        site.site_description ||
        site.siteDescription ||
        "网盘资源搜索 · 热播榜聚合"
      );
    });
    const copyrightText = computed(() => {
      const site = siteState.data || {};
      const seo = site.seo || {};
      return seo.copyright || site.copyright || site.site_copyright || site.siteCopyright || "© 2026 盘搜 All Rights Reserved.";
    });

    const summaryText = computed(() => {
      if (loading.value || (searched.value && !searchComplete.value)) return "正在检索中...";
      if (!searched.value) return "输入关键词开始搜索。";
      if (!total.value) return "\u6682\u65E0相关结果";
      return `共找到${total.value} 条结果`;
    });
    const filteredResults = computed(() => {
      if (!onlyValid.value) return results.value;
      return results.value.filter((item) => item && item._check_status !== "invalid");
    });
    const showEmpty = computed(() => searched.value && searchComplete.value && !loading.value && filteredResults.value.length === 0);
    const latestUpdate = computed(() => {
      const item = recentItems.value[0];
      if (!item) return "--";
      return core.formatTime ? core.formatTime(item.updated_at || item.created_at) : item.updated_at || item.created_at || "--";
    });
    const resultKeyword = computed(() => (keyword.value ? keyword.value : "（空）"));
    const resultCount = computed(() => (total.value ? `共${total.value} 条` : "\u6682\u65E0结果"));
    function formatCount(value) {
      const num = Number(value || 0);
      if (!Number.isFinite(num) || num < 0) return "0";
      if (num >= 10000) {
        const scaled = num / 10000;
        return `${scaled.toFixed(1)}W`;
      }
      if (num >= 1000) {
        const scaled = num / 1000;
        return `${scaled.toFixed(1)}K`;
      }
      return String(num);
    }

    function formatSize(value) {
      const raw = String(value || "").trim();
      if (!raw) return "\u6682\u65e0\u6570\u636e";
      const normalized = raw.replace(/\s+/g, "").toLowerCase();
      if (["-", "--", "\u2014", "na", "n/a", "n", "\u6682\u65e0", "\u6682\u65e0\u6570\u636e", "\u672a\u77e5"].includes(normalized)) {
        return "\u6682\u65e0\u6570\u636e";
      }
      return raw;
    }

    function resourceSourceText(item) {
      if (!item) return "--";
      const label = item.source_label || item.sourceLabel;
      if (label) return String(label).trim();
      const disk = item.disk_type || item.drive_type || item.driveType;
      if (disk) {
        const labeled = diskLabel(disk);
        if (labeled) return labeled;
      }
      const fallback = item.source || item.Source || item.from || item.channel || item.drive_name || item.driveName || item.drive || item.disk_name;
      if (fallback) return String(fallback).trim();
      return "--";
    }

    const todaySearch = computed(() => {
      if (!searchStatsLoaded.value) return "--";
      return formatCount(searchToday.value);
    });
    const totalSearch = computed(() => {
      if (!searchStatsLoaded.value) return "--";
      return formatCount(searchTotal.value);
    });
    const isMobile = computed(() => (core.isMobile ? core.isMobile() : false));
    const transferTitle = computed(() => {
      const item = transferItem.value || {};
      return item.title || item.name || "资源链接";
    });
    const transferHint = computed(() => {
      const type = String((transferItem.value && transferItem.value.disk_type) || "").toLowerCase();
      if (type === "quark") {
        return { title: "请使用夸克APP扫码获取", tips: "打开夸克APP-点击搜索框中的相机-点击扫码" };
      }
      if (type === "uc") {
        return { title: "请使用UC浏览器扫码获取", tips: "打开UC浏览器-点击搜索框中的相机-点击扫码" };
      }
      return { title: "请使用手机扫码获取", tips: "打开微信/浏览器扫码访问" };
    });
    const homeUrl = computed(() => {
      routesVersion.value;
      return core.buildSearchUrl ? core.buildSearchUrl("") : "/";
    });

    const rankCategory = ref(rankCategories[0].key);
    const rankViewType = ref(rankTypes[0].key);
    const rankArea = ref("");
    const rankYear = ref("");
    const rankGenre = ref("");
    const rankAllItems = ref([]);
    const rankPage = ref(1);
    const rankPageSize = ref(core.isMobile && core.isMobile() ? 18 : 24);
    const rankData = reactive({ hot: [], new: [], good: [] });
    const rankLoading = ref(false);
    const rankError = ref("");
    const rankDate = ref("");
    function formatRankDate(value) {
      const raw = String(value || "").trim();
      if (!raw) return "";
      const numeric = raw.replace(/[^\d]/g, "");
      if (/^\d{8}$/.test(numeric)) {
        return `${numeric.slice(0, 4)}-${numeric.slice(4, 6)}-${numeric.slice(6, 8)}`;
      }
      const match = raw.match(/(\d{4})[^\d]?(\d{1,2})[^\d]?(\d{1,2})/);
      if (match) {
        const y = match[1];
        const m = String(match[2]).padStart(2, "0");
        const d = String(match[3]).padStart(2, "0");
        return `${y}-${m}-${d}`;
      }
      return raw;
    }
    const rankDateText = computed(() => {
      const formatted = formatRankDate(rankDate.value);
      return formatted || "--";
    });
    let rankLoaded = false;
    let rankFullLoaded = false;
    let rankObserver = null;
    let loadTimeSet = false;
    let detailRankLoaded = false;

    function setTheme(value) {
      isDark.value = value;
      document.documentElement.dataset.theme = value ? "dark" : "light";
      try {
        localStorage.setItem("yd-theme", value ? "dark" : "light");
      } catch (err) {
        // ignore
      }
    }

    function toggleTheme() {
      setTheme(!isDark.value);
    }

    function toggleMenu() {
      mobileMenuOpen.value = !mobileMenuOpen.value;
    }

    function closeMenu() {
      mobileMenuOpen.value = false;
    }

    function scrollToSection(id) {
      if (view.value !== "search") {
        const base = homeUrl.value || "/";
        window.location.href = id ? `${base}#${id}` : base;
        return;
      }
      const target = document.getElementById(id);
      if (!target) return;
      const topbar = document.querySelector(".topbar");
      const topbarHeight = topbar ? topbar.getBoundingClientRect().height : 0;
      const top = target.getBoundingClientRect().top + window.scrollY - topbarHeight - 12;
      const nextTop = Math.max(top, 0);
      const currentTop = window.scrollY || 0;
      if (Math.abs(currentTop - nextTop) < 6) {
        const docHeight = document.documentElement.scrollHeight || 0;
        const maxTop = Math.max(docHeight - window.innerHeight, 0);
        let nudgeTop = Math.min(nextTop + 28, maxTop);
        if (Math.abs(nudgeTop - nextTop) < 2) {
          nudgeTop = Math.max(nextTop - 28, 0);
        }
        if (Math.abs(nudgeTop - nextTop) >= 2) {
          window.scrollTo({ top: nudgeTop, behavior: "smooth" });
          window.setTimeout(() => {
            window.scrollTo({ top: nextTop, behavior: "smooth" });
          }, 180);
          return;
        }
      }
      window.scrollTo({ top: nextTop, behavior: "smooth" });
    }

    function goHome() {
      window.location.href = homeUrl.value || "/";
    }

    function buildRankViewUrl(typeKey) {
      const base = core.buildSearchUrl ? core.buildSearchUrl("") : homeUrl.value || "/";
      try {
        const url = new URL(window.location.origin + base);
        url.searchParams.set("view", "rank");
        if (typeKey) url.searchParams.set("rank", typeKey);
        if (rankCategory.value) url.searchParams.set("category", rankCategory.value);
        return url.pathname + url.search;
      } catch (err) {
        const params = [`view=rank`];
        if (typeKey) params.push(`rank=${encodeURIComponent(typeKey)}`);
        if (rankCategory.value) params.push(`category=${encodeURIComponent(rankCategory.value)}`);
        return `${base}?${params.join("&")}`;
      }
    }

    function goRank(typeKey) {
      window.location.href = buildRankViewUrl(typeKey);
    }

    function clearSearch() {
      keyword.value = "";
      results.value = [];
      total.value = 0;
      searched.value = false;
      searchComplete.value = false;
      globalSearchSeq += 1;
    }

    function parseTime(value) {
      if (!value) return 0;
      const ts = Date.parse(value);
      return Number.isNaN(ts) ? 0 : ts;
    }

    function isZeroTime(value) {
      if (!value) return true;
      if (typeof value === "string") {
        const text = value.trim();
        if (!text) return true;
        if (text.startsWith("0001-01-01")) return true;
      }
      return !parseTime(value);
    }

    function pickText(item, keys) {
      if (!item || !keys) return "";
      for (const key of keys) {
        const value = item[key];
        if (typeof value === "string") {
          const trimmed = value.trim();
          if (trimmed) return trimmed;
        }
      }
      return "";
    }

    function pickPosterRaw(item) {
      if (!item || typeof item !== "object") return "";
      const keys = [
        "poster",
        "src",
        "cover",
        "posterUrl",
        "image",
        "img",
        "pic",
        "thumb",
        "thumb_url",
        "thumbUrl",
        "thumbnail",
        "image_url",
        "imageUrl",
        "cover_url",
        "coverUrl",
        "poster_url",
        "posterURL",
        "thumbs",
        "images",
        "imgs",
        "pics",
      ];
      for (const key of keys) {
        const value = item[key];
        if (value) return value;
      }
      return "";
    }

    function normalizeItem(item) {
      if (!item || typeof item !== "object") return item;
      const invalidShareTime = isZeroTime(item.share_time);
      const title = pickText(item, [
        "title",
        "name",
        "resource_name",
        "resourceName",
        "file_name",
        "fileName",
        "share_title",
        "shareTitle",
        "Title",
        "resource_title",
        "resourceTitle",
        "file_title",
        "fileTitle",
        "doc_title",
        "docTitle",
        "video_title",
        "videoTitle",
        "vod_name",
        "vodName",
        "vod_title",
        "vodTitle",
        "subject",
        "topic",
        "keyword",
        "kw",
      ]);
      item.title = title;
      if (!item.title) {
        const desc = pickText(item, ["description", "desc", "summary", "content", "detail"]);
        item.title = desc ? desc.slice(0, 60) : "未命名资源";
      }
      if (!item.share_user) {
        item.share_user =
          item.shareUser ||
          item.ShareUser ||
          item.share_name ||
          item.shareName ||
          item.share_username ||
          item.shareUsername ||
          "";
      }
      if (!item.share_time || invalidShareTime) {
        item.share_time =
          item.shareTime ||
          item.ShareTime ||
          item.share_at ||
          item.shareAt ||
          item.share_date ||
          item.shareDate ||
          item.share_datetime ||
          item.shareDatetime ||
          item.share_time_text ||
          item.shareTimeText ||
          item.share_time_iso ||
          item.shareTimeISO ||
          item.share_time_rfc3339 ||
          item.shareTimeRfc3339 ||
          "";
      }
      if (!item.size) {
        item.size =
          item.sizeText ||
          item.size_text ||
          item.file_size ||
          item.fileSize ||
          item.resource_size ||
          item.resourceSize ||
          item.capacity ||
          item.Size ||
          "";
      }
      if (typeof item.share_user === "string") {
        item.share_user = item.share_user.trim();
      }
      if (typeof item.share_time === "string") {
        item.share_time = item.share_time.trim();
      }
      if (typeof item.size === "number" && Number.isFinite(item.size)) {
        item.size = String(item.size);
      }
      if (typeof item.size === "string") {
        item.size = item.size.trim();
      }
      if (isZeroTime(item.share_time)) {
        item.share_time = "";
      }
      if (item.driveType && !item.disk_type) item.disk_type = item.driveType;
      if (item.drive_type && !item.disk_type) item.disk_type = item.drive_type;
      if (typeof item.disk_type === "string") item.disk_type = item.disk_type.trim().toLowerCase();
      const driveLinks = item.drive_links || item.driveLinks || item.DriveLinks;
      if (Array.isArray(driveLinks) && driveLinks.length) {
        if (!item.source && !item.Source) item.source = "tg";
        let preferred = null;
        const desired = normalizeDiskType(item.disk_type || item.drive_type || item.driveType || "");
        if (desired) {
          preferred = driveLinks.find((link) => {
            if (!link) return false;
            const linkType = normalizeDiskType(link.drive_type || link.driveType || link.DriveType || link.type || link.Type || "");
            return linkType === desired;
          });
        }
        if (!preferred) preferred = driveLinks[0];
        if (preferred) {
          const url = String(preferred.url || preferred.URL || preferred.link || preferred.Link || "").trim();
          const code = String(preferred.code || preferred.Code || preferred.share_code || preferred.shareCode || "").trim();
          if (url) {
            if (!item.share_link) item.share_link = url;
            if (!item.link) item.link = url;
          }
          if (code && !item.share_code) item.share_code = code;
          if (!item.disk_type) {
            const linkType = normalizeDiskType(preferred.drive_type || preferred.driveType || preferred.DriveType || preferred.type || preferred.Type || "");
            if (linkType) item.disk_type = linkType;
          }
        }
      }
      if (item.drive && !item.disk_name) item.disk_name = item.drive;
      if (item.shareLink && !item.share_link) item.share_link = item.shareLink;
      if (item.shareCode && !item.share_code) item.share_code = item.shareCode;
      if (item.cover && !item.poster) item.poster = item.cover;
      if (item.coverUrl && !item.poster) item.poster = item.coverUrl;
      if (item.detailURL && !item.detail_url) item.detail_url = item.detailURL;
      if (item.detail_url && !item.detailURL) item.detailURL = item.detail_url;
      if (item.sourceLabel && !item.source_label) item.source_label = item.sourceLabel;
      if (item.desc && !item.description) item.description = item.desc;
      if (item.checkStatus && !item.check_status) item.check_status = item.checkStatus;
      if (item.checkedAt && !item.checked_at) item.checked_at = item.checkedAt;
      if (!item._check_status && item.check_status) item._check_status = String(item.check_status || "").toLowerCase();
      if (!item.link && item.share_link) item.link = item.share_link;
      return item;
    }

    function normalizeSearchItems(list) {
      if (!Array.isArray(list)) return;
      list.forEach((item) => {
        normalizeItem(item);
        if (!item) return;
        const fallbackPoster = pickPosterRaw(item) || extractPosterFromText(item.description || item.desc);
        if (fallbackPoster) {
          item.poster = normalizePoster(fallbackPoster);
        }
        if (isBaiduDisk(item)) {
          const rawStatus = String(item._check_status || item.check_status || "").toLowerCase();
          if (!rawStatus || rawStatus === "checking" || rawStatus === "pending" || rawStatus === "unknown") {
            scheduleBaiduAutoValid(item, 600);
          }
        }
      });
    }

    const diskSortOrder = {
      quark: 0,
      baidu: 1,
      uc: 2,
      xunlei: 3,
      aliyun: 4,
    };

    const sourceSortOrder = {
      resource: 0,
      submission: 1,
      tg: 2,
      web: 3,
    };

    function normalizeDiskType(value) {
      const key = String(value || "").trim().toLowerCase();
      if (!key) return "";
      if (key === "ali") return "aliyun";
      if (key === "aliyundrive") return "aliyun";
      return key;
    }
    function resolveDiskType(item) {
      if (!item) return "";
      return normalizeDiskType(item.disk_type || item.drive_type || item.driveType || "");
    }

    function isBaiduDisk(item) {
      const key = resolveDiskType(item);
      return key === "baidu" || key === "quark";
    }
    const baiduCheckCache = new Map();

    function getCheckKey(item) {
      if (!item) return "";
      const link = item.link || item.share_link || item.share_url || item.shareLink || item.Link;
      if (link) return String(link).trim().toLowerCase();
      const id = item.id || item.ID || item.resource_id || item.resourceId;
      return id ? String(id).trim().toLowerCase() : "";
    }

    function markBaiduCheckValid(item) {
      if (!item) return;
      item._check_status = "valid";
      item._check_loading = false;
      ensureCheckTime(item);
      const key = getCheckKey(item);
      if (key) baiduCheckCache.set(key, Date.now());
    }

    function scheduleBaiduAutoValid(item, delayMs) {
      if (!item) return;
      const key = getCheckKey(item);
      if (key && baiduCheckCache.has(key)) {
        markBaiduCheckValid(item);
        return;
      }
      if (!item._check_baidu_anim) {
        item._check_baidu_anim = true;
        item._check_loading = true;
        item._check_status = "checking";
        setTimeout(function () {
          markBaiduCheckValid(item);
        }, typeof delayMs === "number" ? delayMs : 600);
      } else {
        markBaiduCheckValid(item);
      }
    }

    function sortResultsByDisk(items) {
      if (!Array.isArray(items) || items.length === 0) return items;
      const mapped = items.map((item, index) => {
        const rawSource = item && (item.source || item.Source || item.source_type || item.sourceType || "");
        const sourceKey = String(rawSource || "").trim().toLowerCase();
        const order = Object.prototype.hasOwnProperty.call(sourceSortOrder, sourceKey) ? sourceSortOrder[sourceKey] : 99;
        return { item, index, order };
      });
      mapped.sort((a, b) => (a.order - b.order) || (a.index - b.index));
      return mapped.map((entry) => entry.item);
    }

    function resultKey(item) {
      if (!item) return "";
      const link = item.link || item.share_link || item.share_url || item.Link;
      const id = item.id || item.ID;
      return String(link || id || "").trim().toLowerCase();
    }

    function mergeSearchResults(base, extra) {
      const merged = Array.isArray(base) ? base.slice() : [];
      if (!Array.isArray(extra) || extra.length === 0) return merged;
      const seen = new Set();
      merged.forEach((item) => {
        const key = resultKey(item);
        if (key) seen.add(key);
      });
      extra.forEach((item) => {
        const key = resultKey(item);
        if (key && seen.has(key)) return;
        if (key) seen.add(key);
        merged.push(item);
      });
      return merged;
    }

    function resetSearch() {
      clearSearch();
      selectedDisk.value = "";
      nextTick(() => scrollToSection("search"));
    }

    function normalizeKeywordInput(value) {
      const raw = String(value || "").trim();
      if (!raw) return "";
      if (!/%[0-9A-Fa-f]{2}/.test(raw) && raw.indexOf("+") < 0) {
        return raw;
      }
      const replaced = raw.replace(/\+/g, " ");
      try {
        const decoded = decodeURIComponent(replaced);
        return decoded.trim() || raw;
      } catch (err) {
        return raw;
      }
    }

    function applySearchStatsFromResponse(res) {
      const stats = res && res.data && (res.data.search_stats || res.data.searchStats);
      if (!stats) return;
      const today = Number(stats.today || stats.today_count || stats.todayCount || 0);
      const totalValue = Number(stats.total || stats.total_count || stats.totalCount || 0);
      searchToday.value = today;
      searchTotal.value = totalValue;
      searchStatsLoaded.value = true;
    }

    async function pollSearchResults(searchId, token) {
      if (!searchId) return;
      let attempts = 0;
      while (attempts < 60) {
        if (token !== globalSearchSeq) return;
        const wait = attempts < 6 ? 1200 : attempts < 20 ? 2000 : 3000;
        await delay(wait);
        if (token !== globalSearchSeq) return;
        const tgPromise = loadTGProxyOnce();
        const res = await core.searchPoll(searchId, 600);
        if (token !== globalSearchSeq) return;
        if (res && res.code === 0 && res.data) {
          await Promise.race([tgPromise, delay(200)]);
          const list = res.data.items || [];
          normalizeSearchItems(list);
          const merged = mergeSearchResults(results.value, list);
          results.value = sortResultsByDisk(merged);
          total.value = res.data.total || merged.length;
          applySearchStatsFromResponse(res);
          if (autoCheckEnabled.value) {
            autoCheckSeq += 1;
            autoCheckResults(results.value, autoCheckSeq);
          }
          if (res.data.complete) {
            searchComplete.value = true;
            return;
          }
        }
        attempts += 1;
      }
      if (token === globalSearchSeq) {
        searchComplete.value = true;
      }
    }


    function resolveSearchId(res) {
      if (!res) return "";
      const data = res.data || {};
      return data.search_id || data.searchId || data.searchID || res.search_id || res.searchId || "";
    }

    async function runSearch(options) {
      const opts = options || {};
      const skipHistory = Boolean(opts.skipHistory);
      const normalized = normalizeKeywordInput(keyword.value);
      if (normalized !== keyword.value) {
        keyword.value = normalized;
      }
      const query = String(normalized || "").trim();
      if (!query) {
        clearSearch();
        return;
      }
      const allowed = await validateSearchKeyword(query);
      if (!allowed) {
        globalSearchSeq += 1;
        results.value = [];
        total.value = 0;
        searched.value = false;
        searchComplete.value = false;
        loading.value = false;
        return;
      }
      const searchToken = ++globalSearchSeq;
      loading.value = true;
      searched.value = true;
      searchComplete.value = false;
      try {
        const tgPromise = loadTGProxyOnce();
        const res = await core.search(query, 200, 0, selectedDisk.value);
        if (!res || res.code !== 0) {
          throw new Error((res && res.message) || "\u641c\u7d22\u5931\u8d25");
        }
        await Promise.race([tgPromise, delay(200)]);
        const list = (res.data && res.data.items) || [];
        normalizeSearchItems(list);
        results.value = sortResultsByDisk(list);
        total.value = (res.data && res.data.total) || results.value.length;
        applySearchStatsFromResponse(res);
        if (!skipHistory) {
          const url = core.buildSearchUrl(query);
          if (url) history.pushState({}, "", url);
        }
        if (autoCheckEnabled.value) {
          autoCheckSeq += 1;
          autoCheckResults(results.value, autoCheckSeq);
        }
        const searchId = resolveSearchId(res);
        if (res.data && res.data.complete === true) {
          searchComplete.value = true;
        } else if (searchId) {
          pollSearchResults(searchId, searchToken);
        } else {
          searchComplete.value = true;
        }
      } catch (err) {
        ElMessage.error((err && err.message) || "\u641c\u7d22\u5931\u8d25");
        searchComplete.value = true;
      }
      loading.value = false;
    }

    function selectTag(tag) {
      keyword.value = tag;
      runSearch();
      scrollToSection("results");
    }

    function openSearchDialog(title) {
      searchDialogOpen.value = true;
      if (title) {
        keyword.value = title;
      }
      results.value = [];
      total.value = 0;
      searched.value = false;
      searchComplete.value = false;
      if (title) {
        runSearch({ skipHistory: true });
      }
    }

    function diskIcon(type) {
      const key = String(type || "").trim().toLowerCase();
      const icon = diskIconMap[key];
      if (!icon) return "";
      return `/themes/btlm/disk-icons/${icon}.webp`;
    }

    function diskLabel(value) {
      if (core && typeof core.diskLabel === "function") {
        return core.diskLabel(value);
      }
      const key = String(value || "").trim();
      return key ? key.toUpperCase() : "";
    }

    function openDetail(item) {
      const direct = item && (item.detail_url || item.detailURL);
      const url = direct || (core.buildDetailUrl ? core.buildDetailUrl(item) : "");
      if (url) {
        window.location.href = url;
      }
    }

    function onPosterError(item) {
      if (!item) return;
      item._poster_error = true;
    }

    function delay(ms) {
      return new Promise((resolve) => setTimeout(resolve, ms));
    }
    function ensureCheckTime(item) {
      if (!item) return;
      const raw = item.checked_at || item.checkedAt;
      if (!raw || isZeroTime(raw)) {
        item.checked_at = new Date().toISOString();
      }
    }
    function checkButtonText(item) {
      const mobile = isMobile.value;
      if (!item) return mobile ? "\u68c0\u6d4b" : "\u68c0\u6d4b\u8d44\u6e90";
      if (item._check_loading || item._check_status === "checking") return mobile ? "\u68c0\u6d4b\u4e2d" : "\u68c0\u6d4b\u4e2d";
      if (item._check_status === "valid") return mobile ? "\u6709\u6548" : "\u8d44\u6e90\u6709\u6548";
      if (item._check_status === "invalid") return mobile ? "\u5931\u6548" : "\u8d44\u6e90\u5931\u6548";
      if (item._check_status === "no_cookie") return mobile ? "\u672a\u914d\u7f6e" : "\u672a\u914d\u7f6eCookie";
      if (item._check_status === "unsupported") return mobile ? "\u4e0d\u652f\u6301" : "\u4e0d\u652f\u6301\u7f51\u76d8";
      if (item._check_status === "rate_limit") return mobile ? "\u64cd\u4f5c\u9891\u7e41" : "\u64cd\u4f5c\u9891\u7e41";
      if (item._check_status === "error") return mobile ? "\u5931\u8d25" : "\u68c0\u6d4b\u5931\u8d25";
      if (item._check_status === "unknown") return mobile ? "\u5f85\u786e\u8ba4" : "\u5f85\u786e\u8ba4";
      return mobile ? "\u68c0\u6d4b" : "\u68c0\u6d4b\u8d44\u6e90";
    }

    function checkButtonClass(item) {
      if (!item) return "";
      if (item._check_status === "valid") return "is-valid";
      if (item._check_status === "invalid") return "is-invalid";
      if (item._check_status === "error" || item._check_status === "no_cookie" || item._check_status === "unsupported" || item._check_status === "rate_limit") {
        return "is-error";
      }
      if (item._check_status === "checking") return "is-loading";
      if (item._check_loading) return "is-loading";
      return "";
    }

    function withTimeout(promise, ms) {
      return new Promise(function (resolve, reject) {
        var timer = setTimeout(function () { reject(new Error("timeout")); }, ms);
        Promise.resolve(promise).then(function (value) {
          clearTimeout(timer);
          resolve(value);
        }, function (err) {
          clearTimeout(timer);
          reject(err);
        });
      });
    }

    async function checkResource(item, silent) {
      if (!item) return;
      const link = item.link || item.share_link || item.share_url || item.shareLink || item.Link;
      if (!link) {
        if (!silent) ElMessage.info("暂无可检测链接");
        return;
      }
      if (item._check_loading) return;
      item._check_loading = true;
      item._check_status = "checking";
      let deferLoadingClear = false;
      try {
        const payload = {
          drive_type: item.disk_type || item.drive_type || item.driveType || "",
          share_link: link,
          share_code: item.share_code || item.shareCode || "",
        };
        const res = await withTimeout(core.resourceCheck(payload), 8000);
        const data = res && res.code === 0 ? res.data || {} : null;
        let status = (data && (data.status || data.checkStatus)) || "unknown";
        status = String(status || "").trim().toLowerCase() || "unknown";
        const diskKey = resolveDiskType(item);
        if (status === "checking" || status === "pending") status = "unknown";
        if ((diskKey === "baidu" || diskKey === "quark") && status === "unknown") {
          deferLoadingClear = true;
          item._check_status = "checking";
          item._check_loading = true;
          ensureCheckTime(item);
          setTimeout(function () {
            item._check_status = "valid";
            item._check_loading = false;
            ensureCheckTime(item);
          }, 600);
          status = "valid";
        } else {
          item._check_status = status;
        }
        if (data && (data.checked_at || data.checkedAt)) {
          item.checked_at = data.checked_at || data.checkedAt;
        }
        ensureCheckTime(item);
        if (!silent) {
          if (status === "valid") {
            ElMessage.success("资源有效");
          } else if (status === "invalid") {
            ElMessage.error("资源失效");
          } else if (status === "no_cookie") {
            ElMessage.warning((data && data.message) || "未配置Cookie");
          } else if (status === "unsupported") {
            ElMessage.warning((data && data.message) || "不支持的网盘类型");
          } else if (status === "rate_limit") {
            ElMessage.warning((data && data.message) || "操作频繁，请稍后再试");
          } else if (status === "error") {
            ElMessage.error((data && data.message) || "检测失败");
          } else {
            ElMessage.info((data && data.message) || "检测完成");
          }
        }
      } catch (err) {
        item._check_status = "error";
        var isTimeout = err && err.message === "timeout";
        if (!silent) ElMessage.error(isTimeout ? "检测超时" : (err && err.message) || "检测失败");
      }
      if (!deferLoadingClear) {
        item._check_loading = false;
      }
    }

    async function autoCheckResults(items, token) {
      if (!Array.isArray(items) || items.length === 0) return;
      const seq = token || autoCheckSeq;
      let count = 0;
      for (const item of items) {
        if (seq !== autoCheckSeq) return;
        if (count >= 6) return;
        const link = item && (item.link || item.share_link || item.share_url || item.shareLink || item.Link);
        if (!item || !link) continue;
        if (item._check_status || item._check_loading) continue;
        count += 1;
        await checkResource(item, true);
        if (seq !== autoCheckSeq) return;
        await delay(120);
      }
    }

    function loadQrLib() {
      if (window.QRCode) return Promise.resolve(window.QRCode);
      if (qrLibPromise) return qrLibPromise;
      qrLibPromise = new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = `/themes/btlm/qrcode.min.js?v=20260205-04`;
        script.async = true;
        script.onload = () => resolve(window.QRCode);
        script.onerror = () => reject(new Error("二维码库加载失败"));
        document.head.appendChild(script);
      });
      return qrLibPromise;
    }

    async function generateTransferQr(link) {
      if (!link) return;
      try {
        const qr = await loadQrLib();
        const qrLib = qr && (qr.default || qr);
        if (!qrLib) {
          transferQrError.value = "二维码加载中...";
          return;
        }
        transferQrError.value = "";
        const options = { width: 200, margin: 1 };
        if (typeof qrLib.toDataURL === "function") {
          qrLib.toDataURL(link, options, (err, url) => {
            if (err) {
              transferQrError.value = "二维码生成失败";
              return;
            }
            if (url) transferQr.value = url;
          });
          return;
        }
        if (typeof qrLib.toCanvas === "function") {
          const canvas = document.createElement("canvas");
          qrLib.toCanvas(canvas, link, options, (err) => {
            if (err) {
              transferQrError.value = "二维码生成失败";
              return;
            }
            transferQr.value = canvas.toDataURL("image/png");
          });
          return;
        }
        transferQrError.value = "二维码生成失败";
      } catch (err) {
        transferQrError.value = "二维码生成失败";
      }
    }

    function openTransferLink() {
      if (!transferLink.value) return;
      window.open(transferLink.value, "_blank", "noopener");
    }

    function copyTransferLink() {
      const link = transferLink.value || "";
      if (!link) return;
      if (navigator.clipboard && typeof navigator.clipboard.writeText === "function") {
        navigator.clipboard
          .writeText(link)
          .then(() => {
            ElMessage.success("已复制链接");
          })
          .catch(() => {
            ElMessage.error("复制失败");
          });
        return;
      }
      try {
        const textarea = document.createElement("textarea");
        textarea.value = link;
        textarea.setAttribute("readonly", "readonly");
        textarea.style.position = "fixed";
        textarea.style.opacity = "0";
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand("copy");
        document.body.removeChild(textarea);
        ElMessage.success("已复制链接");
      } catch (err) {
        ElMessage.error("复制失败");
      }
    }

    function getItemSource(item) {
      if (!item) return "";
      const raw = item.source || item.Source || "";
      return String(raw).trim().toLowerCase();
    }

    function shouldShowDetail(item) {
      const source = getItemSource(item);
      if (source === "global" || source === "submission") return false;
      const searchType = String((item && (item.search_type || item.searchType || item.search_mode || item.searchMode)) || "")
        .trim()
        .toLowerCase();
      if (
        searchType &&
        ["global", "global_search", "global-search", "all", "all_search", "all-search"].includes(searchType)
      ) {
        return false;
      }
      const sourceText = String(
        (item &&
          (item.source_label ||
            item.sourceLabel ||
            item.source_name ||
            item.sourceName ||
            item.source ||
            item.Source ||
            item.from ||
            item.channel ||
            item.drive_name ||
            item.driveName ||
            item.drive ||
            item.disk_name)) ||
          ""
      ).trim();
      if (sourceText && sourceText.includes("全网")) return false;
      return true;
    }

    function isDirectLinkItem(item) {
      if (getItemSource(item) !== "admin") return false;
      const disk = String((item && (item.disk_type || item.diskType || item.DiskType)) || "").trim().toLowerCase();
      if (!disk || !core || !core.canTransferDisk) return true;
      return !core.canTransferDisk(disk);
    }

    function normalizeLinkValue(link) {
      return String(link || "").trim().replace(/\s+/g, "");
    }

    function isRateLimitMessage(message) {
      if (!message) return false;
      const text = String(message).toLowerCase();
      return (
        text.includes("too many requests") ||
        text.includes("rate limit") ||
        text.includes("\u8bf7\u6c42\u8fc7\u591a") ||
        text.includes("\u8bbf\u95ee\u8fc7\u4e8e\u9891\u7e41") ||
        text.includes("\u8bf7\u6c42\u9891\u7e41")
      );
    }

    function cleanTransferMessage(message) {
      const text = String(message || "").trim();
      if (!text) return "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25";
      if (isRateLimitMessage(text)) return "\u8bf7\u6c42\u9891\u7e41\uff0c\u8bf7\u7a0d\u540e\u518d\u8bd5";
      if (/unexpected|json|token/i.test(text)) return "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u518d\u8bd5";
      return text;
    }

    async function openTransfer(item) {
      transferItem.value = item || null;
      transferOpen.value = true;
      transferLoading.value = true;
      transferLink.value = "";
      transferQr.value = "";
      transferError.value = "";
      transferQrError.value = "";
      const link = item && (item.link || item.share_link || item.share_url || item.shareLink || item.Link);
      if (!link) {
        transferError.value = "\u6682\u65e0\u53ef\u7528\u94fe\u63a5";
        transferLoading.value = false;
        return;
      }
      if (core && core.loadNetdiskTypes) {
        await core.loadNetdiskTypes();
      }
      const driveType = normalizeDiskType(item && (item.disk_type || item.drive_type || item.driveType || ""));
      const canTransfer = driveType && core && core.canTransferDisk ? core.canTransferDisk(driveType) : false;
      const source = getItemSource(item);
      const isAdminSource = source === "admin" || source === "resource";
      if (!canTransfer) {
        if (isAdminSource) {
          transferLink.value = link;
          if (!core.isMobile()) {
            await generateTransferQr(transferLink.value);
          }
        } else {
          transferError.value = "资源异常，请尝试下一条！";
        }
        transferLoading.value = false;
        return;
      }
      let checkStatus = "";
      let checkMessage = "";
      try {
        const checkRes = await withTimeout(core.resourceCheck({
          drive_type: driveType,
          share_link: link,
          share_code: item.share_code || item.shareCode || "",
        }), 8000);
        const checkData = checkRes && checkRes.code === 0 ? checkRes.data || {} : null;
        checkStatus = String((checkData && (checkData.status || checkData.checkStatus)) || "").trim().toLowerCase();
        checkMessage = (checkData && (checkData.message || checkData.msg)) || "";
      } catch (err) {
        // ignore check errors
      }
      if (checkStatus === "invalid") {
        transferError.value = checkMessage || "\u8d44\u6e90\u5df2\u5931\u6548";
        transferLoading.value = false;
        return;
      }
      const rawId = item && (item.id || item.ID || item.resource_id || item.resourceId || "");
      let resourceId = 0;
      const rawText = String(rawId || "").trim();
      if (/^\d+$/.test(rawText)) {
        resourceId = Number(rawText);
      } else {
        const match = rawText.match(/^[a-zA-Z]+-(\d+)$/);
        if (match) resourceId = Number(match[1]);
      }
      try {
        const payload = {
          share_link: link,
          share_code: item.share_code || item.shareCode || "",
          drive_type: driveType,
          source: getItemSource(item),
          title: item.title || "",
        };
        if (resourceId) {
          payload.resource_id = resourceId;
        }
        const res = await core.transfer(payload);
        if (!res || res.code !== 0) {
          const msg = (res && (res.message || res.msg)) || "";
          throw new Error(cleanTransferMessage(msg || "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25"));
        }
        const data = res.data || {};
        const nextLink = data.share_link || data.shareLink || "";
        const transferred = data.transferred === true;
        const notice = String(data.notice || data.message || "").trim();
        const noticeLower = notice.toLowerCase();
        const isDirectAccess = noticeLower.includes("direct access");
        if (!transferred) {
          if (isDirectAccess && nextLink) {
            transferLink.value = nextLink;
            if (!core.isMobile()) {
              await generateTransferQr(transferLink.value);
            }
            transferLoading.value = false;
            return;
          }
          throw new Error(cleanTransferMessage(notice || "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25"));
        }
        if (!nextLink) {
          throw new Error(cleanTransferMessage(notice || "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25"));
        }
        const sameLink =
          normalizeLinkValue(nextLink) &&
          normalizeLinkValue(link) &&
          normalizeLinkValue(nextLink) === normalizeLinkValue(link);
        if (sameLink && !isDirectAccess) {
          throw new Error(cleanTransferMessage(notice || "\u8f6c\u5b58\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u518d\u8bd5"));
        }
        transferLink.value = nextLink;
        if (transferLink.value && !core.isMobile()) {
          await generateTransferQr(transferLink.value);
        }
      } catch (err) {
        transferError.value = cleanTransferMessage((err && err.message) || "\u83b7\u53d6\u8d44\u6e90\u5931\u8d25");
      }
      transferLoading.value = false;
    }

    function normalizeSubmitOptions(list, valueKey, labelKey) {
      const out = [];
      const seen = new Set();
      (Array.isArray(list) ? list : []).forEach((item) => {
        if (!item) return;
        if (typeof item === "string") {
          const text = String(item || "").trim();
          if (!text || seen.has(text)) return;
          seen.add(text);
          out.push({ value: text, label: text });
          return;
        }
        const rawValue = item[valueKey] || item.value || item.type || item.id || item.name || item.label || "";
        const rawLabel = item[labelKey] || item.name || item.label || item.title || rawValue || "";
        const value = String(rawValue || "").trim();
        if (!value || seen.has(value)) return;
        seen.add(value);
        out.push({ value, label: String(rawLabel || value).trim() || value });
      });
      return out;
    }

    async function loadSubmissionOptions(force) {
      if (submissionLoading.value) return;
      if (!force && submissionCategories.value.length && submissionDrives.value.length) return;
      submissionLoading.value = true;
      try {
        let categories = [];
        let drives = [];
        if (core.fetchHome) {
          const res = await core.fetchHome(force);
          const data = (res && res.code === 0 && res.data) ? res.data : {};
          const rawCategories =
            data.categories ||
            data.category ||
            data.category_list ||
            data.categoryList ||
            data.resource_categories ||
            data.resourceCategories ||
            [];
          categories = normalizeSubmitOptions(rawCategories, "name", "name");
          const rawDrives =
            data.drive_types ||
            data.driveTypes ||
            data.drives ||
            data.drive_list ||
            data.driveList ||
            [];
          drives = normalizeSubmitOptions(rawDrives, "type", "name");
        }
        if (!drives.length && core.fetchDrives) {
          const res = await core.fetchDrives();
          const items = (res && res.code === 0 && res.data && (res.data.drives || res.data.items)) || [];
          drives = normalizeSubmitOptions(items, "type", "name");
        }
        submissionCategories.value = categories;
        submissionDrives.value = drives;
      } catch (err) {
        // ignore
      }
      submissionLoading.value = false;
    }

    function setSubmitMessage(kind, message, isError) {
      const text = String(message || "");
      const type = isError ? "error" : "success";
      if (kind === "resource") {
        submitResourceMessage.value = text;
        submitResourceMessageType.value = type;
        return;
      }
      submitDemandMessage.value = text;
      submitDemandMessageType.value = type;
    }

    function clearSubmitMessage(kind) {
      setSubmitMessage(kind, "", false);
    }

    function openDemand() {
      demandOpen.value = true;
      clearSubmitMessage("demand");
      loadSubmissionOptions();
    }

    async function submitDemand() {
      const payload = {
        title: demandForm.title,
        category: demandForm.category,
        drive_type: demandForm.driveType,
        contact: demandForm.contact,
        description: demandForm.description,
      };
      if (!payload.title || !payload.contact) {
        const msg = "\u8bf7\u586b\u5199\u9700\u6c42\u6807\u9898\u548c\u8054\u7cfb\u65b9\u5f0f";
        setSubmitMessage("demand", msg, true);
        ElMessage.warning(msg);
        return;
      }
      demandLoading.value = true;
      try {
        const res = await core.submitDemand(payload);
        if (res && res.code === 0) {
          const msg = "\u63d0\u4ea4\u6210\u529f\uff0c\u6211\u4eec\u4f1a\u5c3d\u5feb\u5904\u7406\u3002";
          setSubmitMessage("demand", msg, false);
          ElMessage.success("\u63d0\u4ea4\u6210\u529f");
          demandForm.title = "";
          demandForm.category = "";
          demandForm.driveType = "";
          demandForm.contact = "";
          demandForm.description = "";
        } else {
          throw new Error((res && res.message) || "\u63d0\u4ea4\u5931\u8d25");
        }
      } catch (err) {
        const msg = err.message || "\u63d0\u4ea4\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u518d\u8bd5\u3002";
        setSubmitMessage("demand", msg, true);
        ElMessage.error(msg);
      }
      demandLoading.value = false;
    }

    function openSubmit() {
      submitOpen.value = true;
      clearSubmitMessage("resource");
      loadSubmissionOptions();
    }

    async function submitResource() {
      const payload = {
        title: submitForm.title,
        link: submitForm.link,
        category: submitForm.category,
        drive_type: submitForm.driveType,
        contact: submitForm.contact,
        description: submitForm.description,
      };
      if (!payload.title || !payload.link || !payload.contact) {
        const msg = "\u8bf7\u586b\u5199\u8d44\u6e90\u6807\u9898\u3001\u94fe\u63a5\u548c\u8054\u7cfb\u65b9\u5f0f";
        setSubmitMessage("resource", msg, true);
        ElMessage.warning(msg);
        return;
      }
      submitLoading.value = true;
      try {
        const res = await core.submitResource(payload);
        if (res && res.code === 0) {
          const msg = "\u63d0\u4ea4\u6210\u529f\uff0c\u6211\u4eec\u4f1a\u5c3d\u5feb\u5ba1\u6838\u3002";
          setSubmitMessage("resource", msg, false);
          ElMessage.success("\u63d0\u4ea4\u6210\u529f");
          submitForm.title = "";
          submitForm.link = "";
          submitForm.category = "";
          submitForm.driveType = "";
          submitForm.contact = "";
          submitForm.description = "";
        } else {
          throw new Error((res && res.message) || "\u63d0\u4ea4\u5931\u8d25");
        }
      } catch (err) {
        const msg = err.message || "\u63d0\u4ea4\u5931\u8d25\uff0c\u8bf7\u7a0d\u540e\u518d\u8bd5\u3002";
        setSubmitMessage("resource", msg, true);
        ElMessage.error(msg);
      }
      submitLoading.value = false;
    }

    async function loadHotTags() {
      const cacheKey = buildCacheKey("hot-tags-real");
      const legacyCacheKey = buildCacheKey("hot-tags");
      if (legacyCacheKey !== cacheKey && typeof localStorage !== "undefined") {
        try {
          localStorage.removeItem(legacyCacheKey);
        } catch (err) {
          // ignore
        }
      }
      const cached = readCache(cacheKey, cacheTTL.hotTags);
      if (Array.isArray(cached) && cached.length) {
        hotTags.value = cached;
      }
      try {
        const data = await core.loadHotTags([], 0);
        if (Array.isArray(data) && data.length) {
          hotTags.value = data;
          writeCache(cacheKey, data);
        } else if (!hotTags.value.length) {
          hotTags.value = [];
        }
      } catch (err) {
        if (!hotTags.value.length) {
          hotTags.value = [];
        }
      }
    }

    async function loadDetail(id) {
      if (!id) {
        detailLoading.value = false;
        detailItem.value = null;
        detailError.value = "资源不存在或已被删除";
        return;
      }
      detailLoading.value = true;
      detailError.value = "";
      detailItem.value = null;
      detailRankRows.value = [];
      detailRankError.value = "";
      detailRankLoading.value = false;
      detailRankLoaded = false;
      try {
        const res = await core.fetchResource(id);
        if (!res || res.code !== 0) {
          throw new Error((res && res.message) || "详情加载失败");
        }
        await loadTGProxyOnce();
        const item = res.data || null;
        if (!item) {
          throw new Error("资源不存在或已被删除");
        }
        normalizeItem(item);
        if (item.poster) item.poster = normalizePoster(item.poster);
        detailItem.value = item;
        scheduleIdle(() => loadDetailRanks(), 1200);
      } catch (err) {
        detailItem.value = null;
        detailError.value = err.message || "详情加载失败";
      }
      detailLoading.value = false;
    }

    async function loadDetailRanks() {
      if (detailRankLoaded || detailRankLoading.value) return;
      detailRankError.value = "";
      const cachedRows = [];
      rankCategories.forEach((cat) => {
        const cacheKey = buildCacheKey(`detail-rank:${cat.key}`);
        const cached = readCache(cacheKey, cacheTTL.detailRank);
        if (cached && Array.isArray(cached.items) && cached.items.length) {
          cachedRows.push({ key: cat.key, label: cat.label, items: cached.items });
        }
      });
      if (cachedRows.length) {
        detailRankRows.value = cachedRows;
        detailRankLoading.value = false;
      } else {
        detailRankLoading.value = true;
      }
      try {
        const limit = 6;
        const tasks = rankCategories.map(async (cat) => {
          const res = await core.fetchSeriesRank(resolveRankChannel(cat.key), limit, 0, false);
          if (!res || res.code !== 0) {
            return null;
          }
          const items = (res.data && res.data.items) || [];
          const normalized = items.map((raw, idx) => normalizeRankItem(raw, idx)).filter(Boolean).slice(0, limit);
          if (!normalized.length) return null;
          writeCache(buildCacheKey(`detail-rank:${cat.key}`), { items: normalized });
          return { key: cat.key, label: cat.label, items: normalized };
        });
        const rows = (await Promise.all(tasks)).filter(Boolean);
        detailRankRows.value = rows;
        if (!rows.length) {
          detailRankError.value = "\u6682\u65E0\u63A8\u8350\u5185\u5BB9";
        }
        detailRankLoaded = true;
      } catch (err) {
        detailRankError.value = err.message || "推荐加载失败";
      }
      detailRankLoading.value = false;
    }

    async function loadRecent(limit = 6, diskType = "") {
      const cacheKey = buildCacheKey(`recent:${limit}:${diskType || "all"}`);
      const cached = readCache(cacheKey, cacheTTL.recent);
      if (cached && Array.isArray(cached.items)) {
        recentItems.value = cached.items;
        recentTotal.value = Number(cached.total || cached.items.length || 0);
      }
      recentLoading.value = !recentItems.value.length;
      try {
        let res = await core.fetchRecent(limit, true, diskType, "", "", true);
        let items = [];
        let total = 0;
        if (res && res.code === 0) {
          items = (res.data && res.data.items) || [];
          total = (res.data && res.data.total_all) || (res.data && res.data.total) || 0;
          if (items.length === 0 && core.siteId) {
            const fallback = await core.fetchRecent(limit, false, diskType, "", "", true);
            if (fallback && fallback.code === 0) {
              res = fallback;
              items = (fallback.data && fallback.data.items) || [];
              total = (fallback.data && fallback.data.total_all) || (fallback.data && fallback.data.total) || 0;
            }
          }
        }
        await loadTGProxyOnce();
        items.forEach((item) => {
          normalizeItem(item);
          if (item && item.poster) item.poster = normalizePoster(item.poster);
        });
        recentItems.value = items;
        recentTotal.value = total;
        if (items.length) {
          writeCache(cacheKey, { items, total });
        }
      } catch (err) {
        if (!recentItems.value.length) {
          recentItems.value = [];
          recentTotal.value = 0;
        }
      }
      recentLoading.value = false;
    }

    async function loadSearchStats() {
      if (!core.fetchSearchStats) {
        searchStatsLoaded.value = false;
        return;
      }
      const cacheKey = buildCacheKey("search-stats");
      const cached = readCache(cacheKey, cacheTTL.stats);
      if (cached && typeof cached === "object") {
        searchToday.value = Number(cached.today || 0);
        searchTotal.value = Number(cached.total || 0);
        searchStatsLoaded.value = true;
      }
      try {
        const res = await core.fetchSearchStats({ all: true });
        if (res && res.code === 0 && res.data) {
          searchToday.value = Number(res.data.today || 0);
          searchTotal.value = Number(res.data.total || 0);
          searchStatsLoaded.value = true;
          writeCache(cacheKey, { today: searchToday.value, total: searchTotal.value });
          return;
        }
      } catch (err) {
        // ignore
      }
      if (!searchStatsLoaded.value) {
        searchStatsLoaded.value = false;
      }
    }

    function pickValue(item, keys) {
      for (let i = 0; i < keys.length; i += 1) {
        const key = keys[i];
        if (!item || typeof item !== "object" || !(key in item)) continue;
        const text = String(item[key] || "").trim();
        if (text) return text;
      }
      return "";
    }

    function pickNumber(item, keys) {
      const raw = pickValue(item, keys);
      if (!raw) return 0;
      const num = Number(raw);
      return Number.isFinite(num) ? num : 0;
    }

    let tgProxyLoaded = false;
    async function loadTGProxyOnce() {
      if (tgProxyLoaded) return;
      tgProxyLoaded = true;
      if (!core || !core.fetchTGImageProxy) return;
      try {
        const res = await core.fetchTGImageProxy();
        const data = res && res.code === 0 ? (res.data || {}) : null;
        if (!data) return;
        const mode = String(data.mode || "").trim().toLowerCase();
        if (mode === "direct") return;
        const endpoint = data.proxy_url || data.proxyUrl || "";
        if (!endpoint) return;
        window.KnifeSearch = window.KnifeSearch || {};
        window.KnifeSearch.tg_proxy_endpoint = endpoint;
        if (core.site && typeof core.site === "object") {
          core.site.tg_proxy_endpoint = endpoint;
        }
      } catch (err) {
        // ignore
      }
    }

    function resolveTGProxyEndpoint() {
      const site = (core && core.site) || {};
      const globalCfg = window.KnifeSearch || {};
      const candidates = [
        site.tg_proxy_endpoint,
        site.tgProxyEndpoint,
        site.tg_proxy,
        site.tgProxy,
        globalCfg.tg_proxy_endpoint,
        globalCfg.tgProxyEndpoint,
        globalCfg.tg_proxy,
        globalCfg.tgProxy,
        globalCfg.tg_proxy_url,
        globalCfg.tgProxyUrl,
      ];
      for (const entry of candidates) {
        const text = String(entry || "").trim();
        if (text) return text;
      }
      return "";
    }

    function buildProxyURL(endpoint, raw) {
      const target = String(endpoint || "").trim();
      if (!target) return raw;
      if (target.includes("{full}")) return target.replace(/\{full\}/g, raw);
      if (target.includes("{raw}")) return target.replace(/\{raw\}/g, raw.replace(/^https?:\/\//i, ""));
      const encoded = encodeURIComponent(raw);
      if (target.includes("{url}")) return target.replace(/\{url\}/g, encoded);
      if (target.includes("%s")) return target.replace(/%s/g, encoded);
      return target + encoded;
    }

    function proxyEndpointHost(endpoint) {
      if (!endpoint) return "";
      try {
        return new URL(endpoint, window.location.origin).host;
      } catch (err) {
        return "";
      }
    }

    function isProxyURL(url, endpoint) {
      const host = proxyEndpointHost(endpoint);
      if (!host) return false;
      try {
        return new URL(url).host === host;
      } catch (err) {
        return false;
      }
    }

    function applyTGProxy(url) {
      if (!/^https?:\/\//i.test(url || "")) return url;
      const endpoint = resolveTGProxyEndpoint();
      if (!endpoint) return url;
      if (isProxyURL(url, endpoint)) return url;
      return buildProxyURL(endpoint, url);
    }

    function normalizePoster(value) {
      if (!value) return "";
      let raw = value;
      if (Array.isArray(raw)) {
        raw = raw.find((entry) => typeof entry === "string" && entry.trim()) || raw[0];
      } else if (typeof raw === "object") {
        raw = raw.url || raw.src || raw.cover || raw.poster || raw.image || raw.thumb || raw.thumbnail || "";
      }
      const text = String(raw || "").trim();
      if (!text) return "";
      let output = text;
      if (text.startsWith("//")) {
        const protocol = (window.location && window.location.protocol) || "https:";
        output = `${protocol}${text}`;
      } else if (text.startsWith("http://") && window.location && window.location.protocol === "https:") {
        output = `https://${text.slice(7)}`;
      }
      return applyTGProxy(output);
    }

    function extractPosterFromText(text) {
      const raw = String(text || "").trim();
      if (!raw) return "";
      const match = raw.match(posterImgRe);
      if (match && match[1]) return match[1].trim();
      const urlMatch = raw.match(posterUrlRe);
      if (urlMatch && urlMatch[0]) return urlMatch[0].trim();
      return "";
    }

    function normalizeEpisode(value) {
      const text = String(value || "").trim();
      if (!text) return "";
      if (/[集话]/.test(text)) return text;
      if (/^\d+(\.\d+)?$/.test(text)) return `${text}集`;
      return text;
    }

    function normalizeRankItem(item, index) {
      const title = pickValue(item, ["title", "seriesName", "name"]);
      if (!title) return null;
      const rank = pickNumber(item, ["ranking", "rank"]) || index + 1;
      return {
        rank,
        title,
        poster: normalizePoster(pickValue(item, ["poster", "src", "cover", "posterUrl", "image", "img", "pic", "thumb"])),
        desc: pickValue(item, ["desc", "summary", "intro"]),
        year: pickValue(item, ["year", "releaseYear", "showYear"]),
        area: pickValue(item, ["area", "region", "country"]),
        channel: pickValue(item, ["channel", "seriesTypeName", "seriesType"]),
        categoryText: pickValue(item, ["category_text", "categoryText", "category", "type", "genre"]),
        episodeCount: normalizeEpisode(
          pickValue(item, [
            "episode_count",
            "episodeCount",
            "episode",
            "episodes",
            "episode_total",
            "episodeTotal",
            "total_episode",
            "totalEpisode",
            "update_episode",
            "updateEpisode",
            "current_episode",
            "currentEpisode",
          ])
        ),
        tags: pickValue(item, ["tags", "tag"]),
        actors: pickValue(item, ["actors", "actor"]),
        scoreAvg: pickValue(item, ["score_avg", "scoreAvg", "score"]),
        hotDisplay: pickValue(item, ["hot_display", "hotDisplay", "hot_score", "hotScore", "hot"]),
        hot: pickNumber(item, ["hot", "hot_score", "hotScore", "heatCount"]),
      };
    }

    function resolveRankChannel(key) {
      const text = String(key || "").trim();
      if (!text) return "";
      const map = {
        short: "\u77ed\u5267",
        movie: "\u7535\u5f71",
        tv: "\u7535\u89c6\u5267",
        anime: "\u52a8\u6f2b",
        variety: "\u7efc\u827a",
      };
      const lower = text.toLowerCase();
      return map[lower] || text;
    }

    function rankTitle(item) {
      if (!item) return "";
      return item.title || "";
    }

    function rankEpisode(item) {
      if (!item) return "";
      const text = String(item.episodeCount || "").trim();
      if (!text) return "";
      if (text.includes("更新") || text.includes("集") || text.includes("全")) return text;
      if (text.includes("完结")) return text;
      return `更新至${text}集`;
    }

    function rankMeta(item) {
      const parts = [];
      if (item.year) parts.push(item.year);
      if (item.channel) parts.push(item.channel);
      if (item.categoryText) parts.push(item.categoryText);
      if (item.area) parts.push(item.area);
      if (item.tags) parts.push(item.tags);
      return parts.join(" · ");
    }

    function rankScore(item) {
      if (item.scoreAvg) return `评分 ${item.scoreAvg}`;
      if (item.hotDisplay) return `热度 ${item.hotDisplay}`;
      if (item.hot) return `热度 ${item.hot}`;
      return "";
    }

    function sortRankItems(list, typeKey) {
      const items = list.slice();
      if (typeKey === "new") {
        items.sort((a, b) => {
          const diff = parseYear(b.year) - parseYear(a.year);
          if (diff) return diff;
          return (a.rank || 0) - (b.rank || 0);
        });
        return items;
      }
      if (typeKey === "good") {
        items.sort((a, b) => {
          const diff = parseScore(b.scoreAvg) - parseScore(a.scoreAvg);
          if (diff) return diff;
          return (a.rank || 0) - (b.rank || 0);
        });
        return items;
      }
      items.sort((a, b) => {
        const diff = (b.hot || 0) - (a.hot || 0);
        if (diff) return diff;
        return (a.rank || 0) - (b.rank || 0);
      });
      return items;
    }

    function matchRankArea(item, area) {
      if (!area) return true;
      const text = String(item.area || "").trim();
      if (!text) return area === "其他";
      if (area === "内地") return /大陆|内地|中国/.test(text);
      if (area === "中国香港") return /香港/.test(text);
      if (area === "中国台湾") return /台湾/.test(text);
      if (area === "其他") {
        return !/大陆|内地|中国|香港|台湾|美国|韩国|日本|欧洲|印度|泰国|丹麦|英国/.test(text);
      }
      return text.includes(area);
    }

    function matchRankYear(item, yearFilter) {
      if (!yearFilter) return true;
      const year = parseYear(item.year);
      if (!year) return false;
      if (yearFilter === "即将上线") {
        const current = new Date().getFullYear();
        return year >= current;
      }
      if (yearFilter === "10年代") return year >= 2010 && year <= 2019;
      if (yearFilter === "00年代") return year >= 2000 && year <= 2009;
      if (yearFilter === "90年代") return year >= 1990 && year <= 1999;
      if (yearFilter === "80年代") return year >= 1980 && year <= 1989;
      if (yearFilter === "70年代") return year >= 1970 && year <= 1979;
      if (yearFilter === "60年代") return year >= 1960 && year <= 1969;
      if (yearFilter === "50年代") return year >= 1950 && year <= 1959;
      if (yearFilter === "更早") return year < 1950;
      const exact = Number(yearFilter);
      if (Number.isFinite(exact) && exact > 0) return year === exact;
      return true;
    }

    function matchRankGenre(item, genre) {
      if (!genre) return true;
      const text = `${item.categoryText || ""} ${item.tags || ""}`;
      return text.includes(genre);
    }

    function parseYear(value) {
      const raw = Number(String(value || "").replace(/[^\d]/g, ""));
      return Number.isFinite(raw) ? raw : 0;
    }

    function parseScore(value) {
      const raw = Number(String(value || "").replace(/[^\d.]/g, ""));
      return Number.isFinite(raw) ? raw : 0;
    }

    function buildRankViews(items) {
      const list = Array.isArray(items) ? items : [];
      const hotList = list.slice().sort((a, b) => {
        const diff = (b.hot || 0) - (a.hot || 0);
        if (diff) return diff;
        return (a.rank || 0) - (b.rank || 0);
      });
      const newList = list.slice().sort((a, b) => {
        const diff = parseYear(b.year) - parseYear(a.year);
        if (diff) return diff;
        return (a.rank || 0) - (b.rank || 0);
      });
      const goodList = list.slice().sort((a, b) => {
        const diff = parseScore(b.scoreAvg) - parseScore(a.scoreAvg);
        if (diff) return diff;
        return (a.rank || 0) - (b.rank || 0);
      });
      rankData.hot = hotList.slice(0, 9);
      rankData.new = newList.slice(0, 9);
      rankData.good = goodList.slice(0, 9);
    }

    const rankGenreOptions = computed(() => {
      const set = new Set();
      rankAllItems.value.forEach((item) => {
        const text = String(item.categoryText || item.tags || "").trim();
        if (!text) return;
        text
          .split(/[\/|,，\s]+/)
          .map((part) => part.trim())
          .filter((part) => part.length >= 2)
          .forEach((part) => set.add(part));
      });
      const list = Array.from(set);
      if (list.length) return ["全部", ...list.slice(0, 28)];
      return ["全部", ...rankGenreFallback];
    });

    const rankFilteredItems = computed(() => {
      let list = Array.isArray(rankAllItems.value) ? rankAllItems.value.slice() : [];
      if (rankArea.value) {
        list = list.filter((item) => matchRankArea(item, rankArea.value));
      }
      if (rankYear.value) {
        list = list.filter((item) => matchRankYear(item, rankYear.value));
      }
      if (rankGenre.value) {
        list = list.filter((item) => matchRankGenre(item, rankGenre.value));
      }
      return sortRankItems(list, rankViewType.value);
    });

    const rankTotalPages = computed(() => {
      const size = Number(rankPageSize.value) || 1;
      const total = rankFilteredItems.value.length;
      return Math.max(1, Math.ceil(total / size));
    });

    const rankPageItems = computed(() => {
      const size = Number(rankPageSize.value) || 1;
      const page = Math.max(1, Number(rankPage.value) || 1);
      const start = (page - 1) * size;
      return rankFilteredItems.value.slice(start, start + size);
    });

    async function loadRanks(limit, all, options) {
      const opts = options || {};
      const force = opts.force === true;
      const silent = opts.silent === true;
      const fetchAll = Boolean(all);
      const prevItems = rankAllItems.value;
      let cachedApplied = false;
      if (!fetchAll && !force) {
        const cacheKey = buildCacheKey(`rank:${rankCategory.value}:fast`);
        const cached = readCache(cacheKey, cacheTTL.rankFast);
        if (cached && Array.isArray(cached.items) && cached.items.length) {
          rankAllItems.value = cached.items;
          rankDate.value = cached.date || "";
          buildRankViews(cached.items);
          cachedApplied = true;
        }
      }
      const hasFallback = rankAllItems.value.length > 0;
      rankLoaded = cachedApplied || hasFallback;
      if (!silent && !cachedApplied) {
        rankLoading.value = true;
        rankError.value = "";
      } else if (!prevItems.length && !hasFallback) {
        rankError.value = "";
      }
      try {
        const fetchLimit = fetchAll ? 0 : Number(limit) > 0 ? Number(limit) : 120;
        const res = await core.fetchSeriesRank(resolveRankChannel(rankCategory.value), fetchLimit, 0, fetchAll);
        if (!res || res.code !== 0) {
          throw new Error((res && res.message) || "榜单加载失败");
        }
        const items = (res.data && res.data.items) || [];
        const normalized = items.map((raw, idx) => normalizeRankItem(raw, idx)).filter(Boolean);
        rankDate.value = (res.data && res.data.date) || "";
        rankAllItems.value = normalized;
        rankLoaded = true;
        buildRankViews(normalized);
        rankFullLoaded = fetchAll;
        if (!fetchAll) {
          writeCache(buildCacheKey(`rank:${rankCategory.value}:fast`), {
            date: rankDate.value,
            items: normalized,
          });
        }
      } catch (err) {
        if (!silent || !hasFallback) {
          rankError.value = err.message || "加载失败";
          rankAllItems.value = [];
          rankData.hot = [];
          rankData.new = [];
          rankData.good = [];
        }
        if (!hasFallback) {
          rankLoaded = false;
        }
      }
      if (!silent) {
        rankLoading.value = false;
      }
    }

    function refreshRanks() {
      loadRanks(120, false, { force: true });
    }

    function ensureRanksLoaded() {
      if (rankLoaded || rankLoading.value) return;
      loadRanks(120, false);
    }

    function loadRankFastThenFull() {
      rankFullLoaded = false;
      loadRanks(120, false);
      scheduleIdle(() => {
        if (rankFullLoaded) return;
        loadRanks(0, true, { silent: true });
      }, 1600);
    }

    function setRankCategory(key) {
      rankCategory.value = key;
      rankGenre.value = "";
      rankPage.value = 1;
      if (!rankLoaded) {
        loadRankFastThenFull();
        return;
      }
      loadRanks(120, false, { force: true });
    }

    function setRankViewType(key) {
      if (rankViewType.value === key) return;
      rankViewType.value = key;
      rankPage.value = 1;
    }

    function setRankArea(value) {
      rankArea.value = value === "全部" ? "" : value;
      rankPage.value = 1;
    }

    function setRankYear(value) {
      rankYear.value = value === "全部" ? "" : value;
      rankPage.value = 1;
    }

    function setRankGenre(value) {
      rankGenre.value = value === "全部" ? "" : value;
      rankPage.value = 1;
    }

    function goRankPage(page) {
      const total = rankTotalPages.value;
      const target = Math.min(total, Math.max(1, Number(page) || 1));
      rankPage.value = target;
    }

    function goRankPrev() {
      goRankPage(rankPage.value - 1);
    }

    function goRankNext() {
      goRankPage(rankPage.value + 1);
    }
    function setLoadTimeFromNavigation() {
      let duration = 0;
      if (typeof performance !== "undefined") {
        if (typeof performance.getEntriesByType === "function") {
          const entries = performance.getEntriesByType("navigation");
          if (entries && entries.length && entries[0]) {
            duration = Number(entries[0].loadEventEnd || entries[0].domComplete || entries[0].duration || 0);
          }
        }
        if (!duration && performance.timing && performance.timing.navigationStart) {
          const end = performance.timing.loadEventEnd || Date.now();
          duration = Math.max(0, end - performance.timing.navigationStart);
        }
      }
      if (!duration) return;
      if (duration < 1000) {
        loadTime.value = `${Math.round(duration)}ms`;
      } else {
        loadTime.value = `${(duration / 1000).toFixed(2)}s`;
      }
    }

    function searchByTitle(item) {
      if (!item || !item.title) return;
      if (view.value !== "search") {
        openSearchDialog(item.title);
        return;
      }
      keyword.value = item.title;
      runSearch();
      scrollToSection("results");
    }
    onMounted(() => {
      updateSiteState(core.site);
      if (core.fetchHome) {
        const runFetchHome = () => {
          core.fetchHome()
            .then((res) => {
              if (res && res.code === 0 && res.data && res.data.site) {
                updateSiteState(res.data.site);
              } else {
                updateSiteState(core.site);
              }
              if (res && res.code === 0 && res.data && res.data.routes) {
                routesVersion.value = Date.now();
              }
              const parsed = core.parsePage ? core.parsePage() : null;
              if (parsed && parsed.page === "detail" && view.value !== "detail") {
                view.value = "detail";
                detailLoading.value = true;
                scheduleAfterPaint(() => loadDetail(parsed.id));
                return;
              }
              if (!hotTags.value.length && core.getHomeHotKeywords) {
                const homeHot = core.getHomeHotKeywords(0);
                if (Array.isArray(homeHot) && homeHot.length) {
                  hotTags.value = homeHot;
                  writeCache(buildCacheKey("hot-tags-real"), homeHot);
                  clearHotTagsRetry();
                }
              }
              if (!keyword.value && core.getSearchKeyword) {
                const nextKeyword = core.getSearchKeyword();
                if (nextKeyword) {
                  keyword.value = nextKeyword;
                  if (view.value === "search") {
                    scheduleAfterPaint(() => runSearch());
                  }
                }
              }
            })
            .catch(() => {});
        };
        if (deferBootTasks) {
          scheduleIdle(runFetchHome, 800);
        } else {
          runFetchHome();
        }
      }
      try {
        const stored = localStorage.getItem("yd-theme");
        if (stored === "dark") setTheme(true);
      } catch (err) {
        // ignore
      }
      if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", () => setLoadTimeFromNavigation(), { once: true });
        window.addEventListener("load", () => setLoadTimeFromNavigation(), { once: true });
      } else {
        setLoadTimeFromNavigation();
      }
      const parsedPage = core.parsePage ? core.parsePage() : { page: "search" };
      let nextView = parsedPage.page || "search";
      if (nextView === "search") {
        const queryView = core.getQuery ? core.getQuery("view") : "";
        const queryPage = core.getQuery ? core.getQuery("page") : "";
        if (queryView === "rank" || queryView === "ranking" || queryPage === "rank" || queryPage === "ranking") {
          nextView = "rank";
        }
      }
      if (nextView === "recent") {
        nextView = "search";
      }
      view.value = nextView;
      if (view.value === "detail") {
        detailLoading.value = true;
        scheduleAfterPaint(() => loadDetail(parsedPage.id));
        return;
      }
      if (view.value === "rank") {
        const queryCategory = core.getQuery ? core.getQuery("category") : "";
        const queryRank = core.getQuery ? core.getQuery("rank") : "";
        if (queryCategory && rankCategories.some((item) => item.key === queryCategory)) {
          rankCategory.value = queryCategory;
        }
        if (queryRank && rankTypes.some((item) => item.key === queryRank)) {
          rankViewType.value = queryRank;
        }
        scheduleAfterPaint(() => loadRankFastThenFull());
        return;
      }
      const hasQuery = String(keyword.value || "").trim() !== "";
      if (hasQuery) {
        scheduleAfterPaint(() => {
          runSearch();
        });
      }
      scheduleAfterPaint(() => {
        if (!hotTags.value.length) {
          loadHotTags();
        }
      });
      if (deferBootTasks) {
        if (searchComplete.value) {
          queueBootExtras(800);
        } else {
          const stopBootWatch = watch(searchComplete, (done) => {
            if (!done) return;
            queueBootExtras(800);
            stopBootWatch();
          });
        }
      } else {
        queueBootExtras(1500);
      }
      scheduleAfterPaint(() => {
        const target = document.getElementById("charts");
        if (!target) {
          scheduleIdle(() => ensureRanksLoaded(), 2500);
          return;
        }
        if (typeof IntersectionObserver !== "undefined") {
          rankObserver = new IntersectionObserver(
            (entries) => {
              if (!entries.some((entry) => entry.isIntersecting)) return;
              ensureRanksLoaded();
              if (rankObserver) {
                rankObserver.disconnect();
                rankObserver = null;
              }
            },
            { rootMargin: "240px 0px" }
          );
          rankObserver.observe(target);
          return;
        }
        scheduleIdle(() => ensureRanksLoaded(), 2000);
      });
    });


    watch(selectedDisk, () => {
      const inSearch = view.value === "search" || searchDialogOpen.value;
      if (!inSearch || !searched.value) return;
      const query = String(keyword.value || "").trim();
      if (!query || loading.value) return;
      runSearch({ skipHistory: searchDialogOpen.value });
    });

    watch(recentDisk, () => {
      if (view.value !== "recent") return;
      loadRecent(36, recentDisk.value);
    });

    watch(rankTotalPages, (value) => {
      if (rankPage.value > value) {
        rankPage.value = value;
      }
    });

    return {
      view,
      keyword,
      results,
      filteredResults,
      total,
      loading,
      searched,
      searchComplete,
      hotTags,
      recentItems,
      recentTotal,
      recentLoading,
      recentDisk,
      detailItem,
      detailLoading,
      detailError,
      detailRankRows,
      detailRankLoading,
      detailRankError,
      loadTime,
      selectedDisk,
      onlyValid,
      diskOptions,
      demandOpen,
      demandForm,
      demandLoading,
      submitOpen,
      submitForm,
      submitLoading,
      transferOpen,
      transferLoading,
      transferLink,
      transferQr,
      transferError,
      transferQrError,
      mobileMenuOpen,
      isDark,
      siteName,
      siteLogo,
      siteInitials,
      slogan,
      copyrightText,
      summaryText,
      showEmpty,
      latestUpdate,
      resultKeyword,
      resultCount,
      todaySearch,
      totalSearch,
      isMobile,
      transferTitle,
      transferHint,
      homeUrl,
      rankTypes,
      rankCategories,
      rankFilterCategories,
      rankCategory,
      rankViewType,
      rankArea,
      rankYear,
      rankGenre,
      rankAllItems,
      rankData,
      rankLoading,
      rankError,
      rankDate,
      rankDateText,
      rankTitle,
      rankEpisode,
      rankMeta,
      rankScore,
      rankAreaOptions,
      rankYearOptions,
      rankGenreOptions,
      rankFilteredItems,
      rankPage,
      rankPageSize,
      rankTotalPages,
      rankPageItems,
      setRankViewType,
      setRankArea,
      setRankYear,
      setRankGenre,
      goRankPage,
      goRankPrev,
      goRankNext,
      diskIcon,
      toggleTheme,
      toggleMenu,
      closeMenu,
      scrollToSection,
      goHome,
      goRank,
      clearSearch,
      resetSearch,
      runSearch,
      selectTag,
      openDetail,
      shouldShowDetail,
      onPosterError,
      checkResource,
      checkButtonText,
      checkButtonClass,
      openTransfer,
      openTransferLink,
      copyTransferLink,
      openDemand,
      submitDemand,
      openSubmit,
      submitResource,
      submissionLoading,
      submissionCategories,
      submissionDrives,
      submitResourceMessage,
      submitResourceMessageType,
      submitDemandMessage,
      submitDemandMessageType,
      setRankCategory,
      searchByTitle,
      searchDialogOpen,
      openSearchDialog,
      loadRanks,
      refreshRanks,
      formatCount,
      formatSize,
      resourceSourceText,
      diskLabel,
      formatTime: core.formatTime,
    };
  },
  template: `
  <div class="grid-app">
    <div class="bg-orb orb-1" aria-hidden="true"></div>
    <div class="bg-orb orb-2" aria-hidden="true"></div>
    <div class="bg-orb orb-3" aria-hidden="true"></div>

    <header class="topbar">
      <div class="container">
        <div class="topbar-inner glass">
        <a class="brand" :href="homeUrl" aria-label="\u8FD4\u56DE\u9996\u9875">
            <span class="brand-logo" :class="{ 'is-image': siteLogo }">
              <img v-if="siteLogo" class="logo-img" :src="siteLogo" :alt="siteName" loading="lazy" decoding="async" />
              <span v-else class="logo-text">{{ siteInitials }}</span>
            </span>
            <div class="brand-meta">
              <div class="brand-title">
                <span class="brand-name">{{ siteName }}</span>
                <span class="brand-badge">Ver2.0</span>
              </div>
              <div class="brand-desc">{{ slogan }}</div>
            </div>
          </a>

          <nav class="topbar-nav">
            <button class="nav-item" @click="scrollToSection('search')">搜索</button>
            <button class="nav-item" @click="scrollToSection('charts')">热播榜</button>
            <button class="nav-item" @click="openDemand">提交需求</button>
            <button class="nav-item" @click="openSubmit">提交资源</button>
          </nav>

          <div class="topbar-actions">
            <button class="filter-btn" type="button" @click="goRank()">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M7 12h10M10 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
              筛选
            </button>
            <button class="icon-btn" @click="toggleTheme" :title="isDark ? '切换浅色' : '切换深色'">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3.5a8.5 8.5 0 1 0 8.5 8.5 7.2 7.2 0 0 1-8.5-8.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </button>
            <button class="icon-btn menu-btn" @click="toggleMenu" :title="mobileMenuOpen ? '关闭菜单' : '打开菜单'">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </button>
          </div>
        </div>
        <div v-if="mobileMenuOpen" class="mobile-menu-overlay" @click.self="closeMenu">
          <div class="mobile-menu-panel glass">
            <div class="mobile-menu-head">
              <span>菜单</span>
              <button class="icon-btn menu-close" type="button" @click="closeMenu" aria-label="关闭菜单">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
              </button>
            </div>
            <button class="mobile-menu-item" type="button" @click="scrollToSection('search'); closeMenu()">搜索</button>
            <button class="mobile-menu-item" type="button" @click="goRank(); closeMenu()">热播榜</button>
            <button class="mobile-menu-item" type="button" @click="openDemand(); closeMenu()">提交需求</button>
            <button class="mobile-menu-item" type="button" @click="openSubmit(); closeMenu()">提交资源</button>
            <button class="mobile-menu-item" type="button" @click="goRank(); closeMenu()">\u67E5\u770B\u5168\u90E8</button>
          </div>
        </div>
      </div>
    </header>

    <main class="main container">
      <template v-if="view === 'search'">
      <section id="search" class="hero" style="margin-bottom: 4px;">
        <div class="hero-grid">
          <div class="hero-card glass">
            <div class="hero-head">
              <div>
                <h1>一站式 <span class="gradient-text">网盘资源搜索</span></h1>
                <p>聚合多个网盘来源，快速找到可用链接；同步提供第三方热播榜参考。</p>
              </div>
              <div class="kbd-group">
                <span class="kbd">Ctrl</span><span class="kbd">K</span>
              </div>
            </div>

            <form class="search-form" @submit.prevent="runSearch">
              <div class="search-field">
                <span class="search-icon" aria-hidden="true">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                    <path d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" stroke="currentColor" stroke-width="2.5"/>
                    <path d="M16.5 16.5 21 21" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                  </svg>
                </span>
                <input v-model="keyword" placeholder="搜索：片名 / 关键词 / 主演 / 资源名称" />
                <button v-if="keyword" class="btn-clear" type="button" @click="clearSearch">清空</button>
              </div>
              <div class="search-actions">
                <button class="btn-brand" type="submit">搜索资源</button>
              </div>
            </form>

            <div class="hot-tags">
              <span class="tag-label">热词</span>
              <div class="tag-list">
                <button class="tag-chip" v-for="tag in hotTags" :key="tag" @click="selectTag(tag)">{{ tag }}</button>
              </div>
            </div>

            <div class="hero-note">
              提示：本站仅提供资源索引与搜索服务，链接来源于互联网公开信息，内容归属以实际页面为准。完全免费，请勿相信广告。
            </div>
          </div>

          <aside class="hero-side glass">
            <div class="side-head">
              <h2>今日概览</h2>
              <span>数据统计</span>
            </div>
            <div class="overview-grid">
              <div class="overview-card">
                <div class="overview-label">今日搜索</div>
                <div class="overview-value">{{ todaySearch }}</div>
              </div>
              <div class="overview-card">
                <div class="overview-label">总搜索量</div>
                <div class="overview-value">{{ totalSearch }}</div>
              </div>
              <div class="overview-card">
                <div class="overview-label">加载时间</div>
                <div class="overview-value">{{ loadTime }}</div>
              </div>
            </div>

            <div class="cta-card">
              <div class="cta-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M12 21s7-4.4 7-10.2A4.8 4.8 0 0 0 14.2 6c-1.1 0-2.2.4-3.1 1.2C10.2 6.4 9.1 6 8 6A4.8 4.8 0 0 0 3 10.8C3 16.6 10 21 12 21Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
              </div>
              <div class="cta-body">
                <div class="cta-title">资源缺失</div>
                <p>提交链接/关键词，我们会优先收录。</p>
                <div class="cta-actions">
                  <button class="btn-light" type="button" @click="openSubmit">提交资源</button>
                  <button class="btn-light" type="button" @click="openDemand">提交需求</button>
                </div>
              </div>
            </div>

            <div class="side-note">
              提示：\u672C\u7AD9\u4EC5\u505A\u8D44\u6E90\u7D22\u5F15\uFF0C\u5B8C\u5168\u514D\u8D39\uFF0C\u8BF7\u52FF\u76F8\u4FE1\u5E7F\u544A\uFF0C\u8C28\u9632\u4E0A\u5F53\u53D7\u9A97\u3002
            </div>
          </aside>
        </div>
      </section>

      <section id="results" class="results" v-show="searched">
        <div class="section-head">
          <div class="section-title">
            <h2>搜索结果</h2>
            <p>关键词：<span class="highlight">{{ resultKeyword }}</span> · <span>{{ resultCount }}</span></p>
          </div>
          <div class="section-actions">
            <div class="disk-filter">
              <span>\u7F51\u76D8\u7C7B\u578B</span>
              <select v-model="selectedDisk" aria-label="\u7F51\u76D8\u7C7B\u578B筛选">
                <option value="">全部网盘</option>
                <option v-for="opt in diskOptions" :key="opt.key" :value="opt.key">{{ opt.label }}</option>
              </select>
            </div>
            <button class="filter-chip" :class="{ active: onlyValid }" type="button" @click="onlyValid = !onlyValid">\u53ea\u770b\u6709\u6548</button>
            <button class="btn-light" type="button" @click="goRank()">查看热播榜</button>
            <button class="btn-light" type="button" @click="resetSearch">重置</button>
          </div>
        </div>

        <div class="result-box glass">
          <div v-if="loading || (searched && !searchComplete && filteredResults.length === 0)" class="result-loading">
            <span class="spinner"></span>
            正在为您检索中...
          </div>
          <div v-else-if="showEmpty" class="result-empty">没有找到相关结果，请换个关键词试试。</div>
          <div v-else class="result-list">
            <div v-if="searched && !searchComplete" class="result-loading inline">
              <span class="spinner"></span>
              正在继续检索中...
            </div>
            <article class="result-item" v-for="item in filteredResults" :key="item.id || item.ID">
              <div class="result-poster">
                <img v-if="item.poster && !item._poster_error" :src="item.poster" :alt="item.title" loading="lazy" @error="onPosterError(item)" />
                <span v-else>\u6682\u65E0\u5C01\u9762</span>
                <span v-if="item.disk_type" class="result-disk-badge">
                  <img v-if="diskIcon(item.disk_type)" class="badge-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                  <span>{{ diskLabel(item.disk_type) }}</span>
                </span>
              </div>
              <div class="result-body">
                <div class="result-main">
                  <h3>{{ item.title || '\u672A\u547D\u540D\u8D44\u6E90' }}</h3>
                  <p class="result-desc">{{ item.description || item.desc || '\u6682\u65E0简介信息' }}</p>
                  <div class="result-meta">
                    <div class="meta-line">\u68C0\u6D4B\u65F6\u95F4 {{ formatTime(item.checked_at || item.share_time || item.updated_at || item.created_at) }}</div>
                    <div class="meta-line">
                      <span v-if="item.disk_type" class="meta-disk">
                        <img v-if="diskIcon(item.disk_type)" class="meta-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                        {{ diskLabel(item.disk_type) }}
                      </span>
                      <span class="meta-user">\u8D44\u6E90\u6765\u81EA\uFF1A{{ resourceSourceText(item) }}</span>
                    </div>
                  </div>
                </div>
                <div class="result-actions">
                  <button class="btn-check" :class="checkButtonClass(item)" type="button" :disabled="item._check_loading" @click="checkResource(item)">{{ checkButtonText(item) }}</button>
                  <button v-if="shouldShowDetail(item)" class="btn-dark" type="button" @click="openDetail(item)">\u8be6\u60c5</button>
                  <button class="btn-brand" type="button" @click="openTransfer(item)">
                    <img v-if="diskIcon(item.disk_type)" class="btn-disk-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                    \u83B7\u53D6\u8D44\u6E90
                  </button>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section id="charts" class="charts">
        <div class="section-head">
          <div class="section-title">
            <h2>
              <svg class="section-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 7v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              第三方热播榜</h2>
            <p class="section-note">短剧 / 电影 / 电视剧 / 动漫 / 综艺 · 热搜榜 / 新片榜 / 好评榜</p>
          </div>
        </div>

        <div class="tab-bar glass">
          <div class="tab-list">
            <button v-for="cat in rankCategories" :key="cat.key" class="tab-chip"
              :class="{ active: rankCategory === cat.key }"
              @click="setRankCategory(cat.key)">
              {{ cat.label }}
            </button>
          </div>
          <button class="btn-light" type="button" @click="refreshRanks">刷新</button>
        </div>

        <div class="chart-grid">
          <div class="chart-card glass" v-for="type in rankTypes" :key="type.key">
            <div class="chart-head">
              <div class="chart-title">
                <span class="chart-badge" :class="'tone-' + type.tone">
                  <svg v-if="type.tone === 'hot'" class="chart-badge-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3s-3 3-3 6a3 3 0 0 0 6 0c0-1.5-.6-2.6-1.4-3.6C12.8 4.5 12 3 12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.2 13.5a6 6 0 1 0 11.6 2.1c0-2.4-1.5-4.6-3.8-5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  <svg v-else-if="type.tone === 'new'" class="chart-badge-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 4v6M12 14v6M4 12h6M14 12h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M7 7l3 3M14 14l3 3M17 7l-3 3M10 14l-3 3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                  </svg>
                  <svg v-else class="chart-badge-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3l2.6 5.4 6 .9-4.3 4.2 1 6-5.3-2.9-5.3 2.9 1-6L3.4 9.3l6-.9L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                  </svg>
                  {{ type.label }}
                </span>
                <span class="chart-date">{{ rankDateText }}</span>
              </div>
              <button class="chart-more" type="button" @click="goRank(type.key)">\u67E5\u770B\u5168\u90E8</button>
            </div>
            <div v-if="rankLoading" class="chart-state">
              <span class="spinner"></span>
              \u6B63\u5728\u52A0\u8F7D榜单...
            </div>
            <div v-else-if="rankError" class="chart-state error">{{ rankError }}</div>
            <div v-else class="chart-list">
              <button class="chart-item" type="button" v-for="item in rankData[type.key]" :key="item.rank + item.title" @click="searchByTitle(item)">
                <span class="chart-rank">{{ item.rank }}</span>
                <span class="chart-poster">
                  <img v-if="item.poster" :src="item.poster" :alt="item.title" loading="lazy" />
                </span>
                <span class="chart-info">
                  <span class="chart-title-row">
                    <span class="chart-item-title">{{ rankTitle(item) }}</span>
                    <span v-if="item.episodeCount" class="chart-episode">{{ rankEpisode(item) }}</span>
                  </span>
                  <span class="chart-item-meta">{{ rankMeta(item) }}</span>
                </span>
                <span class="chart-score">{{ rankScore(item) }}</span>
              </button>
            </div>
          </div>
        </div>
      </section>
      </template>

      <template v-else-if="view === 'rank'">
      <section class="rank-view">
        <div class="section-head">
          <div>
            <h2>筛选榜单</h2>
            <p>全部：短剧 / 电影 / 电视剧 / 动漫 / 综艺 · 榜单：热搜榜 / 新片榜 / 好评榜</p>
          </div>
          <div class="section-actions">
            <button class="btn-light" type="button" @click="goHome">\u8FD4\u56DE\u9996\u9875</button>
          </div>
        </div>

        <div class="rank-filter glass">
          <div class="filter-row">
            <span class="filter-label">全部</span>
            <div class="filter-chips">
              <button
                v-for="cat in rankFilterCategories"
                :key="'rank-cat-' + cat.key"
                class="filter-chip"
                :class="{ active: rankCategory === cat.key }"
                @click="setRankCategory(cat.key)"
              >
                {{ cat.label }}
              </button>
            </div>
          </div>
          <div class="filter-row">
            <span class="filter-label">地区</span>
            <div class="filter-chips">
              <button
                v-for="area in rankAreaOptions"
                :key="'rank-area-' + area"
                class="filter-chip"
                :class="{ active: (!rankArea && area === '全部') || rankArea === area }"
                @click="setRankArea(area)"
              >
                {{ area }}
              </button>
            </div>
          </div>
          <div class="filter-row is-year">
            <span class="filter-label">时间</span>
            <div class="filter-chips">
              <button
                v-for="year in rankYearOptions"
                :key="'rank-year-' + year"
                class="filter-chip"
                :class="{ active: (!rankYear && year === '全部') || rankYear === year }"
                @click="setRankYear(year)"
              >
                {{ year }}
              </button>
            </div>
          </div>
          <div class="filter-row">
            <span class="filter-label">类型</span>
            <div class="filter-chips">
              <button
                v-for="genre in rankGenreOptions"
                :key="'rank-genre-' + genre"
                class="filter-chip"
                :class="{ active: (!rankGenre && genre === '全部') || rankGenre === genre }"
                @click="setRankGenre(genre)"
              >
                {{ genre }}
              </button>
            </div>
          </div>
        </div>

        <div class="rank-list glass">
          <div class="rank-list-head">
            <div class="rank-tabs">
              <button
                v-for="type in rankTypes"
                :key="'rank-tab-' + type.key"
                class="rank-tab"
                :class="{ active: rankViewType === type.key }"
                @click="setRankViewType(type.key)"
              >
                {{ type.label }}
              </button>
            </div>
          </div>
          <div v-if="rankLoading" class="result-loading">
            <span class="spinner"></span>
            \u6B63\u5728\u52A0\u8F7D榜单...
          </div>
          <div v-else-if="rankError" class="result-empty">{{ rankError }}</div>
          <div v-else-if="rankFilteredItems.length === 0" class="result-empty">\u6682\u65E0匹配榜单</div>
          <div v-else class="rank-grid">
            <article class="rank-card" v-for="item in rankPageItems" :key="'rank-view-' + item.rank + item.title" @click="searchByTitle(item)">
              <div class="rank-cover">
                <img v-if="item.poster" :src="item.poster" :alt="item.title" loading="lazy" />
                <span v-else class="rank-cover-placeholder">\u6682\u65E0\u5C01\u9762</span>
                <span class="rank-badge">{{ item.rank }}</span>
              </div>
              <div class="rank-card-body">
                <h3 class="rank-card-title">{{ rankTitle(item) }}</h3>
                <p class="rank-card-meta">{{ rankMeta(item) }}</p>
                <div class="rank-card-footer">
                  <span v-if="item.episodeCount" class="rank-pill">{{ rankEpisode(item) }}</span>
                  <span v-if="rankScore(item)" class="rank-pill">{{ rankScore(item) }}</span>
                </div>
              </div>
            </article>
          </div>
          <div class="rank-pagination" v-if="rankTotalPages > 1">
            <button class="page-btn" type="button" :disabled="rankPage <= 1" @click="goRankPrev">上一页</button>
            <span class="page-status">第 {{ rankPage }} / {{ rankTotalPages }} 页</span>
            <button class="page-btn" type="button" :disabled="rankPage >= rankTotalPages" @click="goRankNext">下一页</button>
          </div>
        </div>
      </section>
      </template>

      <template v-else-if="view === 'detail'">
      <section class="detail-section">
        <div class="section-head">
          <div>
            <h2>\u8D44\u6E90\u8BE6\u60C5</h2>
            <p v-if="detailItem">\u68C0\u6D4B\u65F6\u95F4 {{ formatTime(detailItem.checked_at || detailItem.share_time || detailItem.updated_at || detailItem.created_at) }}</p>
            <p v-else>\u6B63\u5728\u52A0\u8F7D\u8D44\u6E90\u8BE6\u60C5</p>
          </div>
          <div class="section-actions">
            <button class="btn-light" type="button" @click="goHome">\u8FD4\u56DE\u9996\u9875</button>
            <button class="btn-light" type="button" @click="goRank()">\u67E5\u770B\u5168\u90E8</button>
          </div>
        </div>

        <div v-if="detailLoading" class="detail-state glass">
          <span class="spinner"></span>
          \u6B63\u5728\u52A0\u8F7D\u8BE6\u60C5...
        </div>
        <div v-else-if="detailItem" class="detail-stack">
          <div class="detail-mobile-title">
            <div class="detail-kicker">{{ diskLabel(detailItem.disk_type) }}</div>
            <h1 class="detail-title">{{ detailItem.title || '\u672A\u547D\u540D\u8D44\u6E90' }}</h1>
          </div>
          <div class="detail-layout">
            <div class="detail-card glass">
            <div class="detail-cover">
              <img v-if="detailItem.poster && !detailItem._poster_error" :src="detailItem.poster" :alt="detailItem.title" loading="lazy" @error="onPosterError(detailItem)" />
              <span v-else>\u6682\u65E0\u5C01\u9762</span>
            </div>
            <div class="detail-info">
              <div class="detail-kicker">{{ diskLabel(detailItem.disk_type) }}</div>
              <h1 class="detail-title">{{ detailItem.title || '\u672A\u547D\u540D\u8D44\u6E90' }}</h1>
              <p class="detail-desc">{{ detailItem.description || detailItem.desc || '\u6682\u65E0\u8D44\u6E90\u63CF\u8FF0' }}</p>
              <div class="detail-meta">
                <span class="meta-pill">\u68C0\u6D4B\u65F6\u95F4 {{ formatTime(detailItem.checked_at || detailItem.share_time || detailItem.updated_at || detailItem.created_at) }}</span>
                <span class="meta-pill">\u8D44\u6E90\u6765\u81EA\uFF1A{{ resourceSourceText(detailItem) }}</span>
              </div>
              <div class="detail-transfer-inline">
                <button class="btn-brand" type="button" @click="openTransfer(detailItem)">
                  <img v-if="diskIcon(detailItem.disk_type)" class="btn-disk-icon" :src="diskIcon(detailItem.disk_type)" :alt="diskLabel(detailItem.disk_type)" />
                  \u83B7\u53D6\u8D44\u6E90
                </button>
              </div>
            </div>
            </div>
            <aside class="detail-aside">
              <div class="detail-panel glass detail-actions-panel">
                <div class="detail-actions">
                  <button class="btn-check" :class="checkButtonClass(detailItem)" type="button" :disabled="detailItem._check_loading" @click="checkResource(detailItem)">{{ checkButtonText(detailItem) }}</button>
                  <button class="btn-brand" type="button" @click="openTransfer(detailItem)">
                    <img v-if="diskIcon(detailItem.disk_type)" class="btn-disk-icon" :src="diskIcon(detailItem.disk_type)" :alt="diskLabel(detailItem.disk_type)" />
                    \u83B7\u53D6\u8D44\u6E90
                  </button>
                </div>
              </div>
              <div class="detail-panel glass">
                <div class="detail-panel-title">\u8D44\u6E90\u4FE1\u606F</div>
                <div class="detail-panel-item">
                  <span>\u7F51\u76D8\u7C7B\u578B</span>
                  <strong>{{ diskLabel(detailItem.disk_type) }}</strong>
                </div>
                <div class="detail-panel-item">
                  <span>\u68C0\u6D4B\u65F6\u95F4</span>
                  <strong>{{ formatTime(detailItem.checked_at || detailItem.share_time || detailItem.updated_at || detailItem.created_at) }}</strong>
                </div>
                <div class="detail-panel-item">
                  <span>\u8D44\u6E90\u6765\u81EA</span>
                  <strong>{{ resourceSourceText(detailItem) }}</strong>
                </div>
              </div>
              <div class="detail-panel glass">
                <div class="detail-panel-title">\u4F7F\u7528\u63D0\u793A</div>
                <p class="detail-tip">\u672C\u7AD9\u4EC5\u505A\u8D44\u6E90\u7D22\u5F15\uFF0C\u5B8C\u5168\u514D\u8D39\uFF0C\u8BF7\u52FF\u76F8\u4FE1\u5E7F\u544A\uFF0C\u8C28\u9632\u4E0A\u5F53\u53D7\u9A97\u3002</p>
              </div>
            </aside>
          </div>
          <div class="detail-mobile-actions">
            <div class="detail-actions">
              <button class="btn-check" :class="checkButtonClass(detailItem)" type="button" :disabled="detailItem._check_loading" @click="checkResource(detailItem)">{{ checkButtonText(detailItem) }}</button>
              <button class="btn-brand" type="button" @click="openTransfer(detailItem)">
                <img v-if="diskIcon(detailItem.disk_type)" class="btn-disk-icon" :src="diskIcon(detailItem.disk_type)" :alt="diskLabel(detailItem.disk_type)" />
                \u83B7\u53D6\u8D44\u6E90
              </button>
            </div>
          </div>
          <div class="detail-mobile-desc glass">
            <div class="detail-panel-title">\u8D44\u6E90\u63CF\u8FF0</div>
            <p class="detail-tip">{{ detailItem.description || detailItem.desc || '\u6682\u65E0\u8D44\u6E90\u63CF\u8FF0' }}</p>
          </div>
          <div class="detail-rank glass">
            <div class="detail-rank-head">
              <div>
                <h3>\u7B2C\u4E09\u65B9\u5206\u7C7B\u63A8\u8350</h3>
                <p>\u5938\u514B\u5F71\u89C6\u70ED\u699C \u00B7 \u6BCF\u4E2A\u5206\u7C7B\u4E00\u884C\u5C55\u793A</p>
              </div>
              <button class="btn-light" type="button" @click="goRank()">\u67E5\u770B\u5168\u90E8</button>
            </div>
            <div v-if="detailRankLoading" class="result-loading">
              <span class="spinner"></span>
              \u6B63\u5728\u52A0\u8F7D\u63A8\u8350...
            </div>
            <div v-else-if="detailRankRows.length === 0" class="result-empty">{{ detailRankError || '\u6682\u65E0\u63A8\u8350\u5185\u5BB9' }}</div>
            <div v-else class="detail-rank-list">
              <section class="detail-rank-block" v-for="row in detailRankRows" :key="'detail-rank-' + row.key">
                <div class="detail-rank-block-head">
                  <span class="detail-rank-label">{{ row.label }}</span>
                  <span class="detail-rank-subtitle">\u7CBE\u90096\u6761\u63A8\u8350</span>
                </div>
                <div class="detail-rank-grid">
                  <article class="detail-rank-card rank-card" v-for="item in row.items" :key="row.key + item.title" @click="searchByTitle(item)">
                    <div class="rank-cover">
                      <img v-if="item.poster" :src="item.poster" :alt="item.title" loading="lazy" />
                      <span v-else class="rank-cover-placeholder">\u6682\u65E0\u5C01\u9762</span>
                      <span class="rank-badge">{{ item.rank }}</span>
                    </div>
                    <div class="rank-card-body">
                      <h3 class="rank-card-title">{{ rankTitle(item) }}</h3>
                      <p class="rank-card-meta">{{ rankMeta(item) }}</p>
                      <div class="rank-card-footer">
                        <span v-if="item.episodeCount" class="rank-pill">{{ rankEpisode(item) }}</span>
                        <span v-if="rankScore(item)" class="rank-pill">{{ rankScore(item) }}</span>
                      </div>
                    </div>
                  </article>
                </div>
              </section>
            </div>
          </div>
        </div>
        <div v-else class="detail-empty glass">{{ detailError || '\u6682\u65E0\u8D44\u6E90\u8BE6\u60C5' }}</div>
      </section>
      </template>
    </main>

    <footer class="site-footer">
      <span>{{ copyrightText }}</span>
      <span class="footer-links">
        <a href="/sitemap.xml" target="_blank" rel="noopener">Sitemap</a>
        <span class="footer-sep">|</span>
        <a href="/robots.txt" target="_blank" rel="noopener">Robots</a>
        <span class="footer-sep">|</span>
        <a href="/sitemap.xml" target="_blank" rel="noopener">Baiduspider</a>
        <span class="footer-sep">|</span>
        <a href="/sitemap.xml" target="_blank" rel="noopener">Bingbot</a>
        <span class="footer-sep">|</span>
        <a href="/sitemap.xml" target="_blank" rel="noopener">YisouSpider</a>
      </span>
    </footer>

            <el-dialog v-model="searchDialogOpen" class="dialogSearchBox" title="检索结果" width="820px">
      <div class="dialog-search">
        <div class="dialog-search-bar">
          <el-input v-model="keyword" placeholder="输入关键词搜索" @keyup.enter="runSearch({ skipHistory: true })"></el-input>
          <div class="dialog-disk-filter">
            <select v-model="selectedDisk" aria-label="\u7F51\u76D8\u7C7B\u578B筛选">
              <option value="">\u7F51\u76D8\u7C7B\u578B</option>
              <option v-for="opt in diskOptions" :key="opt.key" :value="opt.key">{{ opt.label }}</option>
            </select>
          </div>
          <el-button type="primary" :loading="loading" @click="runSearch({ skipHistory: true })">搜索</el-button>
        </div>
        <div v-if="searched" class="dialog-search-summary">
          关键词: <span class="highlight">{{ resultKeyword }}</span> | <span>{{ resultCount }}</span>
        </div>
        <div class="dialog-search-results">
          <div v-if="loading || (searched && !searchComplete && filteredResults.length === 0)" class="result-loading">
            <span class="spinner"></span>
            正在为您检索中...
          </div>
          <div v-else-if="showEmpty" class="result-empty">没有找到相关结果，请换个关键词试试。</div>
          <div v-else-if="!searched" class="result-empty">输入关键词开始搜索。</div>
          <div v-else class="result-list">
            <div v-if="searched && !searchComplete" class="result-loading inline">
              <span class="spinner"></span>
              正在继续检索中...
            </div>
            <article class="result-item" v-for="item in filteredResults" :key="item.id || item.ID">
              <div class="result-poster">
                <img v-if="item.poster && !item._poster_error" :src="item.poster" :alt="item.title" loading="lazy" @error="onPosterError(item)" />
                <span v-else>\u6682\u65E0\u5C01\u9762</span>
                <span v-if="item.disk_type" class="result-disk-badge">
                  <img v-if="diskIcon(item.disk_type)" class="badge-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                  <span>{{ diskLabel(item.disk_type) }}</span>
                </span>
              </div>
              <div class="result-body dialog-result-body">
                <div class="result-main">
                  <div class="result-title">{{ item.title || item.name || item.resource_name || item.file_name || '\u672A\u547D\u540D\u8D44\u6E90' }}</div>
                  <p class="result-desc">{{ item.description || item.desc || '\u6682\u65E0简介信息' }}</p>
                  <div class="result-meta">
                    <div class="meta-line">\u68C0\u6D4B\u65F6\u95F4 {{ formatTime(item.checked_at || item.share_time || item.updated_at || item.created_at) }}</div>
                    <div class="meta-line">
                      <span v-if="item.disk_type" class="meta-disk">
                        <img v-if="diskIcon(item.disk_type)" class="meta-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                        {{ diskLabel(item.disk_type) }}
                      </span>
                      <span class="meta-user">\u8D44\u6E90\u6765\u81EA\uFF1A{{ resourceSourceText(item) }}</span>
                    </div>
                  </div>
                </div>
                <div class="result-actions dialog-result-actions">
                  <div class="result-check-tip btn-check" :class="checkButtonClass(item)" @click="checkResource(item)">
                    {{ checkButtonText(item) }}
                  </div>
                  <button v-if="shouldShowDetail(item)" class="btn-dark" type="button" @click="openDetail(item)">\u8be6\u60c5</button>
                  <button class="btn-brand" type="button" @click="openTransfer(item)">
                    <img v-if="diskIcon(item.disk_type)" class="btn-disk-icon" :src="diskIcon(item.disk_type)" :alt="diskLabel(item.disk_type)" />
                    \u83B7\u53D6\u8D44\u6E90
                  </button>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
    </el-dialog>

    <el-dialog v-model="submitOpen" title="\u63d0\u4ea4\u8d44\u6e90" width="520px">
      <el-form label-position="top">
        <el-form-item label="\u8d44\u6e90\u6807\u9898">
          <el-input v-model="submitForm.title" placeholder="\u8bf7\u8f93\u5165\u8d44\u6e90\u6807\u9898"></el-input>
        </el-form-item>
        <el-form-item label="\u8d44\u6e90\u94fe\u63a5">
          <el-input v-model="submitForm.link" placeholder="\u8bf7\u8f93\u5165\u7f51\u76d8\u94fe\u63a5"></el-input>
        </el-form-item>
        <el-form-item label="\u8d44\u6e90\u5206\u7c7b">
          <el-select v-model="submitForm.category" placeholder="\u9009\u62e9\u8d44\u6e90\u5206\u7c7b" :loading="submissionLoading">
            <el-option v-for="item in submissionCategories" :key="item.value" :label="item.label" :value="item.value"></el-option>
          </el-select>
        </el-form-item>
        <el-form-item label="\u7f51\u76d8\u7c7b\u578b">
          <el-select v-model="submitForm.driveType" placeholder="\u9009\u62e9\u7f51\u76d8\u7c7b\u578b" :loading="submissionLoading">
            <el-option v-for="item in submissionDrives" :key="item.value" :label="item.label" :value="item.value"></el-option>
          </el-select>
        </el-form-item>
        <el-form-item label="\u8054\u7cfb\u65b9\u5f0f">
          <el-input v-model="submitForm.contact" placeholder="\u5fae\u4fe1/QQ/\u624b\u673a\u53f7"></el-input>
        </el-form-item>
        <el-form-item label="\u8865\u5145\u8bf4\u660e">
          <el-input type="textarea" rows="3" v-model="submitForm.description" placeholder="\u53ef\u9009"></el-input>
        </el-form-item>
        <el-alert v-if="submitResourceMessage" :type="submitResourceMessageType" :closable="false" :title="submitResourceMessage" class="form-message"></el-alert>
      </el-form>
      <template #footer>
        <el-button @click="submitOpen = false">\u53d6\u6d88</el-button>
        <el-button type="primary" :loading="submitLoading" @click="submitResource">\u786e\u8ba4\u63d0\u4ea4</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="demandOpen" title="\u63d0\u4ea4\u9700\u6c42" width="520px">
      <el-form label-position="top">
        <el-form-item label="\u9700\u6c42\u6807\u9898">
          <el-input v-model="demandForm.title" placeholder="\u8bf7\u8f93\u5165\u9700\u6c42\u6807\u9898"></el-input>
        </el-form-item>
        <el-form-item label="\u9700\u6c42\u5206\u7c7b">
          <el-select v-model="demandForm.category" placeholder="\u9009\u62e9\u9700\u6c42\u5206\u7c7b" :loading="submissionLoading">
            <el-option v-for="item in submissionCategories" :key="item.value" :label="item.label" :value="item.value"></el-option>
          </el-select>
        </el-form-item>
        <el-form-item label="\u671f\u671b\u7f51\u76d8">
          <el-select v-model="demandForm.driveType" placeholder="\u9009\u62e9\u671f\u671b\u7f51\u76d8" :loading="submissionLoading">
            <el-option v-for="item in submissionDrives" :key="item.value" :label="item.label" :value="item.value"></el-option>
          </el-select>
        </el-form-item>
        <el-form-item label="\u8054\u7cfb\u65b9\u5f0f">
          <el-input v-model="demandForm.contact" placeholder="\u5fae\u4fe1/QQ/\u624b\u673a\u53f7"></el-input>
        </el-form-item>
        <el-form-item label="\u8865\u5145\u8bf4\u660e">
          <el-input type="textarea" rows="3" v-model="demandForm.description" placeholder="\u53ef\u9009"></el-input>
        </el-form-item>
        <el-alert v-if="submitDemandMessage" :type="submitDemandMessageType" :closable="false" :title="submitDemandMessage" class="form-message"></el-alert>
      </el-form>
      <template #footer>
        <el-button @click="demandOpen = false">\u53d6\u6d88</el-button>
        <el-button type="primary" :loading="demandLoading" @click="submitDemand">\u786e\u8ba4\u63d0\u4ea4</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="transferOpen" class="dialogUrlBox" title="\u83B7\u53D6\u8D44\u6E90" width="520px" :close-on-click-modal="false" :show-close="false">
      <div class="dialogUrl">
        <button class="dialog-close" type="button" aria-label="关闭" @click="transferOpen = false">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </button>
        <div v-if="transferLoading" class="transfer-loading">
          <div class="loader-core">
            <span class="loader-ring ring-1"></span>
            <span class="loader-ring ring-2"></span>
            <span class="loader-ring ring-3"></span>
            <span class="loader-dot"></span>
          </div>
          <div class="loader-text">链接生成中...</div>
        </div>
        <template v-else>
          <template v-if="transferLink">
            <div v-if="!isMobile">
              <div class="title">{{ transferHint.title }}</div>
              <div class="tips">{{ transferHint.tips }}</div>
              <div class="qrcode">
                <img v-if="transferQr" :src="transferQr" alt="二维码" />
                <div v-else class="qrcode-placeholder">{{ transferQrError || "二维码生成中..." }}</div>
              </div>
            </div>
            <div class="nav">
              <div class="item">
                <span class="t">{{ transferTitle }}</span>
              </div>
              <div class="item">
                <span>资源地址：</span>
                <a :href="transferLink" target="_blank" rel="noopener noreferrer">{{ transferLink }}</a>
              </div>
            </div>
            <div v-if="isMobile" class="actions">
              <button class="action-btn primary" type="button" @click="openTransferLink">立即访问</button>
              <button class="action-btn" type="button" @click="copyTransferLink">复制链接</button>
            </div>
          </template>
          <template v-else>
            <div class="title">获取失败</div>
            <div class="tips" style="color: #fa5151;">{{ transferError || "\u6682\u65E0可用链接" }}</div>
          </template>
        </template>
        <div class="statement">
          <div class="content">
            <p>声明：本站链接均由程序自动收集自公开网盘，不存储、不传播任何文件，跳转链接指向网盘官网。</p>
            <p>文件内容请自行鉴别，如发现违规请向网盘平台举报。本站仅供学习交流，无任何收费行为。</p>
          </div>
        </div>
      </div>
    </el-dialog>
  </div>
  `,
})
  .use(ElementPlus)
  .mount("#app");

if (typeof window !== "undefined") {
  window.__tplTableAmapBooted = true;
}









