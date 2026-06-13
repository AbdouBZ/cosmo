/** @type {import('tailwindcss').Config} */
export default {
  darkMode: "class",
  content: ["./index.html", "./src/**/*.{ts,tsx}"],
  theme: {
    extend: {
      colors: {
        border: "hsl(var(--border))",
        input: "hsl(var(--input))",
        ring: "hsl(var(--ring))",
        background: "hsl(var(--background))",
        foreground: "hsl(var(--foreground))",
        primary: {
          DEFAULT: "hsl(var(--primary))",
          foreground: "hsl(var(--primary-foreground))",
        },
        secondary: {
          DEFAULT: "hsl(var(--secondary))",
          foreground: "hsl(var(--secondary-foreground))",
        },
        destructive: {
          DEFAULT: "hsl(var(--destructive))",
          foreground: "hsl(var(--destructive-foreground))",
        },
        muted: {
          DEFAULT: "hsl(var(--muted))",
          foreground: "hsl(var(--muted-foreground))",
        },
        accent: {
          DEFAULT: "hsl(var(--accent))",
          foreground: "hsl(var(--accent-foreground))",
        },
        popover: {
          DEFAULT: "hsl(var(--popover))",
          foreground: "hsl(var(--popover-foreground))",
        },
        card: {
          DEFAULT: "hsl(var(--card))",
          foreground: "hsl(var(--card-foreground))",
        },
        brand: {
          50: "#fdf8f0",
          100: "#f9edda",
          200: "#f2d7b0",
          300: "#e9bc7d",
          400: "#e09d4a",
          500: "#d4852e",
          600: "#c36d23",
          700: "#a2541f",
          800: "#834321",
          900: "#6b3920",
          950: "#3a1c0e",
        },
        marron: {
          50: "#f3f1ee",
          100: "#e0dbd3",
          200: "#c1b7a9",
          300: "#a2917a",
          400: "#8b7359",
          500: "#6B3A2A",
          600: "#5a3123",
          700: "#4a281c",
          800: "#3a1f16",
          900: "#2a1610",
        },
        gold: {
          50: "#fdfae8",
          100: "#f8f0c5",
          200: "#f2df8e",
          300: "#eac94d",
          400: "#C9A84C",
          500: "#d4a72c",
          600: "#bf8a1a",
          700: "#9f6916",
          800: "#82531a",
          900: "#6d441b",
        },
      },
      fontFamily: {
        sans: ["Inter", "system-ui", "sans-serif"],
      },
      borderRadius: {
        lg: "var(--radius)",
        md: "calc(var(--radius) - 2px)",
        sm: "calc(var(--radius) - 4px)",
      },
    },
  },
  plugins: [],
};
