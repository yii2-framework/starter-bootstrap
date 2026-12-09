/*!
 * Client entry point of the `inertia-vue` layer.
 *
 * Boots the Inertia Vue 3 client against the `#app` root of the root view `resources/views/app.php`, sends the CSRF
 * token of Yii with every request, wraps every resolved page in the shared {@link Layout} component, and mounts the
 * tree via `createApp` + `createInertiaApp`.
 *
 * Pages are resolved eagerly from `resources/js/Pages/**\/*.vue` via Vite's `import.meta.glob`, so every page is
 * part of the production bundle and available synchronously at navigation time.
 *
 * @see https://inertiajs.com/client-side-setup
 */
import { createApp, h } from "vue";
import { createInertiaApp, http, router } from "@inertiajs/vue3";
import Layout from "./Components/Layout.vue";
import { sendCsrfToken } from "./csrf.js";
import "../css/app.css";

const appEl = document.getElementById("app");
const payloadEl = appEl?.querySelector('script[type="application/json"]');

if (!appEl || !payloadEl?.textContent) {
  throw new Error("Inertia bootstrap payload not found in `#app`.");
}

const pageData = JSON.parse(payloadEl.textContent);

sendCsrfToken(http, router, pageData);

createInertiaApp({
  id: "app",
  page: pageData,
  progress: {
    delay: 250,
    color: "#40b3d8",
    includeCSS: true,
    showSpinner: true,
  },
  defaults: {
    viewTransition: true,
  },
  resolve: (name) => {
    const pages = import.meta.glob("./Pages/**/*.vue", { eager: true });
    const page = pages[`./Pages/${name}.vue`];

    if (!page) {
      throw new Error(`Page component "${name}" not found.`);
    }

    page.default.layout = page.default.layout ?? Layout;

    return page;
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el);
  },
});
