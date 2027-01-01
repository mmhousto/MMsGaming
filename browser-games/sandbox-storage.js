/*
 * Games in this folder run in a sandboxed frame, where the browser blocks
 * localStorage (so a game can never read anything belonging to the site).
 * This gives them an in-memory stand-in: scores last until the page closes.
 * Each game's index.html loads it before its own scripts.
 */
(function () {
  try { window.localStorage.getItem('x'); return; } catch (e) { /* blocked: use the stand-in */ }
  var data = Object.create(null);
  var methods = {
    getItem: function (k) { k = String(k); return k in data ? data[k] : null; },
    setItem: function (k, v) { data[String(k)] = String(v); },
    removeItem: function (k) { delete data[String(k)]; },
    clear: function () { data = Object.create(null); },
    key: function (i) { return Object.keys(data)[i] || null; }
  };
  var store = Object.create(window.Storage ? Storage.prototype : Object.prototype);
  Object.keys(methods).forEach(function (m) { Object.defineProperty(store, m, { value: methods[m] }); });
  Object.defineProperty(window, 'localStorage', { value: store });
})();
