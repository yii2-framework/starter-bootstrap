/*!
 * Enhance the homepage's native quote form and example link with inline responses.
 */
(() => {
  "use strict";

  const panel = document.querySelector("[data-quote-console]");
  if (!panel || !window.fetch) return;

  const form = panel.querySelector("[data-quote-form]");
  const quantity = form.elements.namedItem("quantity");
  const invalid = panel.querySelector("[data-quote-invalid]");
  const options = panel.querySelector("[data-quote-options]");
  const output = panel.querySelector("[data-quote-output]");
  const caption = output.querySelector("[data-quote-caption]");
  const status = output.querySelector("[data-quote-status]");
  const line = output.querySelector("[data-quote-line]");
  const body = output.querySelector("[data-quote-body]");
  const announcement = panel.querySelector("[data-quote-announcement]");
  const reasons = { 200: "OK", 400: "Bad Request", 405: "Method Not Allowed" };
  let currentRequest;

  async function send(method, url) {
    currentRequest?.abort();
    const controller = new AbortController();
    currentRequest = controller;

    const requestLine = method + " " + url.pathname + url.search;
    output.hidden = false;
    line.textContent = requestLine;
    caption.textContent = "Response";
    status.textContent = "Sending…";
    output.dataset.state = "pending";
    body.textContent = "";
    announcement.textContent = "Sending " + requestLine;

    try {
      const response = await fetch(url, {
        method,
        headers: { Accept: "application/json" },
        signal: controller.signal,
      });
      const text = await response.text();
      if (controller.signal.aborted) return;

      const statusText = (response.status + " " + (response.statusText || reasons[response.status] || "")).trim();
      status.textContent = statusText;
      output.dataset.state = response.ok ? "ok" : "error";

      if (response.headers.get("Content-Type")?.includes("application/json")) {
        const json = JSON.parse(text);
        if (response.ok) {
          body.textContent = JSON.stringify(json, null, 2);
        } else {
          caption.textContent = "Error summary";
          const allow = response.headers.get("Allow");
          const message = JSON.stringify({ name: json.name, message: json.message }, null, 2);
          body.textContent = allow ? "Allow: " + allow + "\n\n" + message : message;
        }
      } else {
        body.textContent = text || "(Empty body)";
      }
      announcement.textContent = requestLine + " returned " + statusText + ".";
    } catch (error) {
      if (controller.signal.aborted) return;
      output.dataset.state = "error";
      status.textContent = "Request failed";
      body.textContent = "Could not read the response. Send the request again.";
      announcement.textContent = requestLine + " failed. Send the request again.";
    }
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const url = new URL(form.action);
    for (const [key, value] of new FormData(form)) url.searchParams.set(key, value);
    send("GET", url);
  });

  invalid.addEventListener("click", (event) => {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    const url = new URL(invalid.href);
    quantity.value = url.searchParams.get("quantity");
    send("GET", url);
  });

  options.addEventListener("click", () => {
    const url = new URL(options.dataset.quoteOptions, document.baseURI);
    quantity.value = url.searchParams.get("quantity");
    send("OPTIONS", url);
  });
  options.hidden = false;
})();
