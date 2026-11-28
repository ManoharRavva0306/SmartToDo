(function () {
    const STORAGE_KEY = "smarttodo_theme";

    function applyThemeClass(theme) {
        const isDark = theme === "dark";
        document.documentElement.classList.toggle("dark-theme", isDark);
        if (document.body) {
            document.body.classList.toggle("dark-theme", isDark);
        }
    }

    function getTheme() {
        return localStorage.getItem(STORAGE_KEY) === "dark" ? "dark" : "light";
    }

    function setTheme(theme) {
        const normalized = theme === "dark" ? "dark" : "light";
        localStorage.setItem(STORAGE_KEY, normalized);
        applyThemeClass(normalized);
        window.dispatchEvent(new CustomEvent("smarttodo:theme-change", { detail: { theme: normalized } }));
        return normalized;
    }

    function toggleTheme() {
        return setTheme(getTheme() === "dark" ? "light" : "dark");
    }

    applyThemeClass(getTheme());

    document.addEventListener("DOMContentLoaded", function () {
        applyThemeClass(getTheme());
    });

    window.SmartTodoTheme = {
        get: getTheme,
        set: setTheme,
        toggle: toggleTheme
    };
})();
