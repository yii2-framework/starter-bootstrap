/*!
 * Color mode for Bootstrap 6.
 *
 * The page always carries an explicit `data-bs-theme` on `<html>`: the choice stored in `localStorage` under `theme`
 * when there is one, otherwise the system preference, which is followed live while no choice is stored. `site.css`
 * keys its palette on that attribute, so the colors never depend on how a browser resolves `light-dark()` inside
 * custom properties. Without JavaScript, `site.css` falls back to the `prefers-color-scheme` media query.
 *
 * Loaded in `<head>` so the theme applies before the first paint. It also marks `<html>` with the `js` class, which
 * `site.css` uses to keep content readable when scripts do not run. It reads and writes only its own `theme` key.
 */
(() => {
  "use strict";

  const KEY = "theme";
  const root = document.documentElement;
  const query = window.matchMedia("(prefers-color-scheme: dark)");

  root.classList.add("js");

  const normalize = (value) => (value === "dark" || value === "light" ? value : null);

  const getStoredTheme = () => {
    try {
      return normalize(localStorage.getItem(KEY));
    } catch {
      return null;
    }
  };

  const setStoredTheme = (theme) => {
    try {
      localStorage.setItem(KEY, theme);
    } catch {
      // storage unavailable (private mode or blocked): the choice lasts for this page only.
    }
  };

  const systemTheme = () => (query.matches ? "dark" : "light");

  // `color-scheme` is also set inline, so a stale inline value written by another script cannot override the choice.
  const apply = (theme) => {
    root.setAttribute("data-bs-theme", theme);
    root.style.colorScheme = theme;
  };

  apply(getStoredTheme() ?? systemTheme());

  query.addEventListener("change", () => {
    if (getStoredTheme() === null) {
      apply(systemTheme());
    }
  });

  // another tab changed or cleared the choice.
  window.addEventListener("storage", (event) => {
    if (event.key === KEY || event.key === null) {
      apply(getStoredTheme() ?? systemTheme());
    }
  });

  document.addEventListener("click", (event) => {
    const toggle = event.target instanceof Element ? event.target.closest("[data-theme-toggle]") : null;

    if (toggle === null) {
      return;
    }

    const next = root.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";

    apply(next);
    setStoredTheme(next);
  });
})();
