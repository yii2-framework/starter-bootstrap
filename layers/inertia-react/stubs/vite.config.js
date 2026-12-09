import fs from "node:fs";
import path from "node:path";

import tailwindcss from "@tailwindcss/vite";
import react from "@vitejs/plugin-react";
import { defineConfig } from "vite";

// address the browser loads the client from while `npm run dev` runs; keep it in step with `server.port`.
const devServerUrl = "http://localhost:5173";

/**
 * Writes `public/hot` with the address of the development server while `npm run dev` runs, and removes it when the
 * server stops: PHP loads the client from the development server only while the file exists, and the build in
 * `public/build` otherwise.
 */
const hotFile = () => {
  const file = path.resolve(import.meta.dirname, "public/hot");
  const remove = () => fs.rmSync(file, { force: true });

  return {
    name: "yii-hot-file",
    apply: "serve",
    configureServer(server) {
      server.httpServer?.once("listening", () => {
        fs.writeFileSync(file, devServerUrl);
      });
      server.httpServer?.once("close", remove);

      process.once("exit", remove);

      // `exit` does not fire on a signal unless the process exits by itself.
      for (const signal of ["SIGINT", "SIGTERM", "SIGHUP"]) {
        process.once(signal, () => process.exit());
      }
    },
  };
};

export default defineConfig({
  plugins: [tailwindcss(), react(), hotFile()],
  resolve: {
    alias: {
      "@": path.resolve(import.meta.dirname, "resources/js"),
    },
  },
  build: {
    manifest: true,
    copyPublicDir: false,
    outDir: "public/build",
    rollupOptions: {
      input: "resources/js/app.jsx",
    },
  },
  server: {
    origin: devServerUrl,
    port: 5173,
    strictPort: true,
  },
});
