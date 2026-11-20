import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import tailwindcss from "@tailwindcss/vite";

// base "./" so the build works from any folder on the host
export default defineConfig({ plugins: [react(), tailwindcss()], base: "./" });
