/** @type {import('tailwindcss').Config} */
// Sistem desain SMK Al-Amien.
// Hijau hutan sebagai identitas, mint sebagai latar section (bukan putih polos),
// kuning sebagai ajakan utama, hijau sebagai tombol kedua.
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
        // HUTAN — identitas: hero, blok gelap, judul
        hutan: {
          500: "#12583E",
          600: "#0F4C36",
          700: "#0D4531",
          800: "#0A3B2A",
          900: "#073024"
        },

        // MINT — latar section. Inti perbaikan "terlalu putih".
        mint: {
          50: "#F2FAF6",
          100: "#EAF6EF",
          200: "#DCEFE4",
          300: "#BFE3CF",
          400: "#A9D8BE"
        },

        // KUNING — ajakan utama saja (Daftar SPMB) + coretan garis bawah heading.
        // kuning-700 untuk teks di atas latar terang (kontras aman).
        kuning: {
          400: "#FFD666",
          500: "#FFC93C",
          700: "#8A6500"
        },

        // HIJAU — tombol kedua, tautan, ikon centang
        hijau: {
          400: "#16BC5E",
          500: "#12A150",
          600: "#0E8442"
        },

        // Netral — nama deskriptif supaya perannya jelas
        ink: "#16241E",
        muted: "#5F7269",
        line: "#E1EBE5",
        krem: "#FDF8EC",

        // Status & peringatan saja
        pita: {
          50: "#FDECEC",
          500: "#C1272D",
          700: "#961E23"
        }
      },

      fontFamily: {
        display: ['"Plus Jakarta Sans"', "ui-sans-serif", "system-ui", "sans-serif"],
        sans: ['"Inter Tight"', "ui-sans-serif", "system-ui", "sans-serif"],
        mono: ['"JetBrains Mono"', "ui-monospace", "SFMono-Regular", "monospace"]
      },

      letterSpacing: {
        display: "-0.018em"
      },

      borderRadius: {
        card: "18px",
        pill: "999px"
      },

      boxShadow: {
        card: "0 1px 2px 0 rgb(15 76 54 / 0.05)",
        lift: "0 22px 46px -22px rgb(15 76 54 / 0.32)",
        float: "0 18px 36px -16px rgb(0 0 0 / 0.45)"
      },

      maxWidth: {
        container: "1160px"
      }
    }
  },
  plugins: [require("@tailwindcss/forms"), require("@tailwindcss/typography")]
};
