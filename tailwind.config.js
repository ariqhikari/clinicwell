const defaultTheme = require("tailwindcss/defaultTheme");
const colors = require("tailwindcss/colors");

module.exports = {
    darkMode: "class",
    content: [
        "./resources/js/**/*.js",
        "./resources/views/**/*.blade.php",
        "./src/**/*.php",
        "./resources/js/**/*.vue",
        "./node_modules/flowbite/**/*.js",
        "./node_modules/flowbite-vue/**/*.{js,jsx,ts,tsx,vue}",
    ],
    safelist: [
        "md:max-w-xl",
        "sm:max-w-2xl",
        "sm:max-w-3xl",
        "sm:max-w-4xl",
        "lg:max-w-2xl",
        "lg:max-w-3xl",
        "xl:max-w-4xl",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: "#ecf2ff",
                    100: "#dde7ff",
                    200: "#c2d2ff",
                    300: "#9cb4ff",
                    400: "#758aff",
                    500: "#6571ff",
                    600: "#3636f5",
                    700: "#2d2ad8",
                    800: "#2525ae",
                    900: "#262989",
                    950: "#171650",
                },
                secondary: colors.blue,
                orange: colors.orange,
                positive: colors.emerald,
                success: colors.emerald,
                warning: colors.amber,
                negative: colors.red,
                danger: colors.red,
                info: colors.sky,
            },
            inset: {
                "-0.5": "-0.125rem",
            },
            spacing: {
                44: "11rem",
                18: "4.5rem",
                95: "23.75rem",
                125: "31.25rem",
                140: "35rem",
            },
            opacity: {
                15: ".15",
                30: "0.3",
                40: "0.4",
            },
            minHeight: {
                "(screen-content)": "calc(100vh - 9.625rem)",
            },
            fontFamily: {
                sans: ["Poppins", ...defaultTheme.fontFamily.sans],
            },
            maxWidth: {
                "8xl": "88rem",
            },
            rotate: {
                25: "25deg",
                "-25": "-25deg",
            },
        },
    },
    variants: {
        extend: {
            translate: ["group-hover"],
        },
    },
    plugins: [
        require("@tailwindcss/forms"),
        require("@tailwindcss/typography"),
        require("flowbite/plugin"),
    ],
};
