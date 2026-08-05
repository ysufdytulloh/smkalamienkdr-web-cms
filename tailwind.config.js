/** @type {import('tailwindcss').Config} */
// Konsep A: Vokasi Lestari — Tweak hex, role allocation baru
// Tidak perlu rename class di blade — langsung ganti hex saja
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Filament/**/*.php",
    "./resources/views/filament/**/*.blade.php"
  ],
  theme: {
    extend: {
      colors: {
        // PRIMARY: Ocean Teal — Buttons, CTA, Interactive
        primary: {
          50: "#ecfeff",
          100: "#cffafe",
          200: "#a5f3fc",
          300: "#67e8f9",
          400: "#22d3ee",
          500: "#06b6d4",
          600: "#0891b2",
          700: "#0e7490",
          800: "#155e75",
          900: "#164e63",
          950: "#083344"
        },

        // BRAND: Forest Green — Identitas & Trust
        // Tweaked: 700-950 lebih dalam dari Tailwind default
        brand: {
          50: "#f0fdf4",
          100: "#dcfce7",
          200: "#bbf7d0",
          300: "#86efac",
          400: "#4ade80",
          500: "#22c55e",
          600: "#16a34a",
          700: "#0e6d35", // <-- tweaked (was #15803d)
          800: "#0a5229", // <-- tweaked (was #166534)
          900: "#073a1c", // <-- tweaked (was #14532d)
          950: "#041810"
        },

        // ACCENT: Pure Gold — HIGHLIGHT SAJA
        // Tweaked: lebih kuning-emas, kurang oranye-amber
        accent: {
          50: "#fffbeb",
          100: "#fef3c7",
          200: "#fde68a",
          300: "#fcd34d",
          400: "#f5c518", // <-- tweaked (was #fbbf24)
          500: "#d4a017", // <-- tweaked (was #f59e0b)
          600: "#b8860b", // <-- tweaked (was #d97706)
          700: "#8b6508",
          800: "#6b4c06",
          900: "#523a05",
          950: "#2e2003"
        },

        // RED: Vermillion — Status, Alert, Notifikasi
        // Dari warna pita merah di logo SMK Al-Amien
        red: {
          50: "#fef2f2",
          100: "#fee2e2",
          200: "#fecaca",
          300: "#fca5a5",
          400: "#f87171",
          500: "#ef4444",
          600: "#dc2626",
          700: "#b91c1c",
          800: "#991b1b",
          900: "#7f1d1d",
          950: "#450a0a"
        }
      },

      fontFamily: {
        sans: [
          '"Plus Jakarta Sans"',
          "ui-sans-serif",
          "system-ui",
          "sans-serif"
        ]
      },

      boxShadow: {
        soft:
          "0 2px 15px -3px rgba(0,0,0,.07), 0 10px 20px -2px rgba(0,0,0,.04)",
        card: "0 1px 3px 0 rgb(0 0 0 / 0.08), 0 1px 2px -1px rgb(0 0 0 / 0.06)",
        glow: "0 4px 20px -2px rgba(8, 145, 178, 0.35)", // primary-600
        green: "0 4px 20px -2px rgba(14, 109, 53, 0.25)", // brand-700 tweaked
        gold: "0 4px 20px -2px rgba(212, 160, 23, 0.30)", // accent-500 tweaked
        red: "0 4px 20px -2px rgba(220, 38, 38, 0.25)" // red-600
      }
    }
  },
  plugins: [require("@tailwindcss/forms"), require("@tailwindcss/typography")]
};
