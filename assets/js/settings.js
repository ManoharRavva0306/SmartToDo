const App = window.SmartTodoApp;
App.requireAuth();

const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const timezoneSelect = document.getElementById("timezone");
const profileNameEl = document.getElementById("profileName");
const profileEmailEl = document.getElementById("profileEmail");
const profileAvatarEl = document.getElementById("profileAvatar");
const accountEmailEl = document.getElementById("accountEmail");
const accountIdEl = document.getElementById("accountId");
const settingsMessage = document.getElementById("settingsMessage");
const saveSettingsBtn = document.getElementById("saveSettingsBtn");
const copyUserIdBtn = document.getElementById("copyUserIdBtn");

const lightThemeRadio = document.getElementById("lightTheme");
const darkThemeRadio = document.getElementById("darkTheme");
const lightThemeOption = document.getElementById("lightThemeOption");
const darkThemeOption = document.getElementById("darkThemeOption");

function showMessage(message, isError) {
    settingsMessage.textContent = message;
    settingsMessage.className = "form-message " + (isError ? "error" : "success");
    if (message) {
        setTimeout(function () {
            settingsMessage.textContent = "";
            settingsMessage.className = "form-message";
        }, 3200);
    }
}

function syncThemeCards(theme) {
    const isDark = theme === "dark";
    darkThemeRadio.checked = isDark;
    lightThemeRadio.checked = !isDark;
    darkThemeOption.classList.toggle("selected", isDark);
    lightThemeOption.classList.toggle("selected", !isDark);
}

function setTheme(theme) {
    const applied = window.SmartTodoTheme.set(theme);
    syncThemeCards(applied);
}

function displayProfile(profile) {
    const user = App.getStoredUser() || {};
    const fullName =
        (profile && profile.full_name) ||
        user.user_metadata?.full_name ||
        (user.email ? user.email.split("@")[0] : "User");
    const email = user.email || (profile && profile.email) || "";
    const userId = (profile && profile.id) || user.id || "N/A";

    fullNameInput.value = fullName;
    profileNameEl.textContent = fullName;
    profileEmailEl.textContent = email || "No email";
    emailInput.value = email;
    accountEmailEl.textContent = email || "N/A";
    accountIdEl.textContent = userId;
    timezoneSelect.value = (profile && profile.timezone) || "Asia/Kolkata";
    profileAvatarEl.textContent = App.getUserInitial(fullName);

    const theme =
        (profile && profile.theme) ||
        window.SmartTodoTheme.get() ||
        "light";
    setTheme(theme);
}

async function loadProfile() {
    try {
        const result = await App.apiRequest("../api/profile/get.php", { method: "GET" });
        if (!result) return;

        if (!result.response.ok || result.data.success === false) {
            displayProfile({});
            return;
        }

        const profile = result.data.profile || result.data.data || result.data.user || {};
        displayProfile(profile);
    } catch (error) {
        console.error(error);
        displayProfile({});
    }
}

async function saveSettings() {
    const fullName = fullNameInput.value.trim();
    const timezone = timezoneSelect.value;
    const theme = document.querySelector('input[name="theme"]:checked')?.value || "light";

    if (!fullName) {
        showMessage("Full name is required.", true);
        return;
    }

    saveSettingsBtn.disabled = true;
    saveSettingsBtn.textContent = "Saving...";

    try {
        const result = await App.apiRequest("../api/profile/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                full_name: fullName,
                timezone: timezone,
                theme: theme
            })
        });
        if (!result) return;

        if (!result.response.ok || result.data.success === false) {
            throw new Error(result.data.message || "Failed to update profile");
        }

        setTheme(theme);
        profileNameEl.textContent = fullName;
        profileAvatarEl.textContent = App.getUserInitial(fullName);

        const user = App.getStoredUser() || {};
        if (!user.user_metadata) user.user_metadata = {};
        user.user_metadata.full_name = fullName;
        localStorage.setItem("user", JSON.stringify(user));
        App.populateSidebarUser();

        showMessage("Settings saved successfully.", false);
        App.showToast("Settings saved", "success");
    } catch (error) {
        console.error(error);
        showMessage(error.message, true);
    } finally {
        saveSettingsBtn.disabled = false;
        saveSettingsBtn.textContent = "Save Changes";
    }
}

lightThemeOption.addEventListener("click", function () {
    setTheme("light");
});

darkThemeOption.addEventListener("click", function () {
    setTheme("dark");
});

window.addEventListener("smarttodo:theme-change", function (event) {
    syncThemeCards(event.detail.theme);
});

saveSettingsBtn.addEventListener("click", saveSettings);
document.getElementById("profileForm").addEventListener("submit", function (event) {
    event.preventDefault();
    saveSettings();
});

copyUserIdBtn.addEventListener("click", async function () {
    const idText = accountIdEl.textContent.trim();
    if (!idText || idText === "Loading..." || idText === "N/A") return;
    try {
        await navigator.clipboard.writeText(idText);
        App.showToast("User ID copied to clipboard", "success");
    } catch (error) {
        App.showToast("Unable to copy ID", "error");
    }
});

window.saveSettings = saveSettings;

loadProfile();
