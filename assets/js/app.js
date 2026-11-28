(function () {
    const TOKEN_KEY = "access_token";
    const REFRESH_KEY = "refresh_token";
    const USER_KEY = "user";
    const COOKIE_NAME = "smarttodo_access_token";

    function getAccessToken() {
        return localStorage.getItem(TOKEN_KEY);
    }

    function setAccessCookie(token) {
        if (!token) return;
        document.cookie =
            COOKIE_NAME + "=" + encodeURIComponent(token) + "; path=/; SameSite=Lax";
    }

    function clearSession() {
        localStorage.removeItem(TOKEN_KEY);
        localStorage.removeItem(REFRESH_KEY);
        localStorage.removeItem(USER_KEY);
        document.cookie =
            COOKIE_NAME + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=Lax";
    }

    function requireAuth() {
        const token = getAccessToken();
        if (!token) {
            window.location.replace("login.php");
            return null;
        }
        setAccessCookie(token);
        return token;
    }

    function logout() {
        clearSession();
        window.location.replace("login.php");
    }

    function getStoredUser() {
        try {
            const raw = localStorage.getItem(USER_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (error) {
            return null;
        }
    }

    function getUserDisplayName(userObj) {
        const u = userObj || getStoredUser();
        if (!u) return "Workspace";
        return (
            u.user_metadata?.full_name ||
            u.full_name ||
            (u.email ? u.email.split("@")[0] : "User")
        );
    }

    function getUserInitial(name) {
        const text = String(name || "U").trim();
        return text ? text.charAt(0).toUpperCase() : "U";
    }

    async function apiRequest(url, options) {
        const opts = options || {};
        const token = getAccessToken();
        if (!token) {
            window.location.replace("login.php");
            return null;
        }

        setAccessCookie(token);

        const headers = Object.assign({}, opts.headers || {}, {
            Authorization: "Bearer " + token,
            "X-Access-Token": token
        });

        const response = await fetch(url, Object.assign({}, opts, {
            headers: headers,
            credentials: "same-origin"
        }));

        let data = {};
        try {
            data = await response.json();
        } catch (error) {
            throw new Error("Server returned an unexpected response (HTTP " + response.status + ").");
        }

        if (response.status === 401) {
            clearSession();
            window.location.replace("login.php");
            return null;
        }

        return { response: response, data: data };
    }

    function escapeHTML(value) {
        if (value === null || value === undefined) return "";
        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatDate(dateString) {
        if (!dateString) return "";
        const normalized = String(dateString).length === 10
            ? dateString + "T00:00:00"
            : dateString;
        const date = new Date(normalized);
        if (isNaN(date.getTime())) return String(dateString);
        return date.toLocaleDateString("en-US", {
            day: "numeric",
            month: "short",
            year: "numeric"
        });
    }

    function formatTime(timeString) {
        if (!timeString) return "";
        const parts = String(timeString).split(":");
        const hourNum = parseInt(parts[0], 10);
        if (isNaN(hourNum)) return String(timeString);
        const minute = parts[1] || "00";
        const period = hourNum >= 12 ? "PM" : "AM";
        const hour12 = hourNum % 12 || 12;
        return hour12 + ":" + minute + " " + period;
    }

    function formatDateTime(dateString) {
        if (!dateString) return "";
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return String(dateString);
        return date.toLocaleString("en-US", {
            day: "numeric",
            month: "short",
            year: "numeric",
            hour: "numeric",
            minute: "2-digit"
        });
    }

    function isOverdue(dateString, status) {
        if (!dateString || status === "completed") return false;
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, "0");
        const dd = String(today.getDate()).padStart(2, "0");
        return String(dateString).slice(0, 10) < yyyy + "-" + mm + "-" + dd;
    }

    function showToast(message, type) {
        if (!message) return;
        let container = document.getElementById("toastContainer");
        if (!container) {
            container = document.createElement("div");
            container.id = "toastContainer";
            container.className = "toast-container";
            document.body.appendChild(container);
        }

        const toast = document.createElement("div");
        toast.className = "toast " + (type ? "toast-" + type : "");
        toast.innerHTML = '<span class="toast-dot"></span><span>' + escapeHTML(message) + "</span>";
        container.appendChild(toast);

        setTimeout(function () {
            toast.remove();
        }, 3200);
    }

    function populateSidebarUser() {
        const user = getStoredUser();
        const name = getUserDisplayName(user);
        const email = user && user.email ? user.email : "Signed in";

        const avatarEl = document.getElementById("sidebarUserAvatar");
        const nameEl = document.getElementById("sidebarUserName");
        const emailEl = document.getElementById("sidebarUserEmail");

        if (avatarEl) avatarEl.textContent = getUserInitial(name);
        if (nameEl) nameEl.textContent = name;
        if (emailEl) emailEl.textContent = email;
    }

    function updateThemeToggleLabel() {
        const btn = document.getElementById("sidebarThemeToggle");
        if (!btn || !window.SmartTodoTheme) return;
        const isDark = window.SmartTodoTheme.get() === "dark";
        const label = btn.querySelector("[data-theme-label]");
        const sunIcon = btn.querySelector("[data-icon-sun]");
        const moonIcon = btn.querySelector("[data-icon-moon]");
        if (label) label.textContent = isDark ? "Light Mode" : "Dark Mode";
        if (sunIcon) sunIcon.style.display = isDark ? "block" : "none";
        if (moonIcon) moonIcon.style.display = isDark ? "none" : "block";
    }

    function setupSidebar() {
        const sidebar = document.getElementById("appSidebar");
        const backdrop = document.getElementById("sidebarBackdrop");
        const mobileBtn = document.getElementById("mobileMenuBtn");
        const closeBtn = document.getElementById("sidebarCloseBtn");
        const themeBtn = document.getElementById("sidebarThemeToggle");
        const logoutBtn = document.getElementById("logoutButton");

        function openSidebar() {
            if (sidebar) sidebar.classList.add("open");
            if (backdrop) backdrop.classList.add("show");
        }

        function closeSidebar() {
            if (sidebar) sidebar.classList.remove("open");
            if (backdrop) backdrop.classList.remove("show");
        }

        if (mobileBtn) mobileBtn.addEventListener("click", openSidebar);
        if (closeBtn) closeBtn.addEventListener("click", closeSidebar);
        if (backdrop) backdrop.addEventListener("click", closeSidebar);

        if (themeBtn && window.SmartTodoTheme) {
            themeBtn.addEventListener("click", function () {
                window.SmartTodoTheme.toggle();
            });
            updateThemeToggleLabel();
            window.addEventListener("smarttodo:theme-change", updateThemeToggleLabel);
        }

        if (logoutBtn) {
            logoutBtn.addEventListener("click", logout);
        }

        populateSidebarUser();
    }

    document.addEventListener("DOMContentLoaded", setupSidebar);

    window.SmartTodoApp = {
        getAccessToken: getAccessToken,
        setAccessCookie: setAccessCookie,
        clearSession: clearSession,
        requireAuth: requireAuth,
        logout: logout,
        getStoredUser: getStoredUser,
        getUserDisplayName: getUserDisplayName,
        getUserInitial: getUserInitial,
        apiRequest: apiRequest,
        escapeHTML: escapeHTML,
        formatDate: formatDate,
        formatTime: formatTime,
        formatDateTime: formatDateTime,
        isOverdue: isOverdue,
        showToast: showToast,
        populateSidebarUser: populateSidebarUser
    };

    window.logout = logout;
})();
