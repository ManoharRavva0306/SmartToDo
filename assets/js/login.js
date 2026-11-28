const loginForm = document.getElementById("loginForm");
const loginMessage = document.getElementById("loginMessage");
const loginButton = document.getElementById("loginButton");

document.querySelectorAll("[data-toggle-password]").forEach(function (btn) {
    btn.addEventListener("click", function () {
        const target = document.getElementById(btn.getAttribute("data-toggle-password"));
        if (!target) return;
        const show = target.type === "password";
        target.type = show ? "text" : "password";
        btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
});

function setLoginMessage(text, type) {
    loginMessage.textContent = text;
    loginMessage.className = "auth-message" + (type ? " " + type : "");
}

loginForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    setLoginMessage("Signing in...", "");
    loginButton.disabled = true;
    loginButton.textContent = "Signing in...";

    try {
        const response = await fetch("../auth/login.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email: email, password: password })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            setLoginMessage(data.message || "Invalid email or password.", "error");
            return;
        }

        localStorage.setItem("access_token", data.access_token);
        localStorage.setItem("refresh_token", data.refresh_token);
        localStorage.setItem("user", JSON.stringify(data.user));
        document.cookie =
            "smarttodo_access_token=" +
            encodeURIComponent(data.access_token) +
            "; path=/; SameSite=Lax";

        setLoginMessage("Signed in! Redirecting...", "success");
        window.location.replace("dashboard.php");
    } catch (error) {
        console.error("Login error:", error);
        setLoginMessage("Unable to connect to server. Please try again.", "error");
    } finally {
        loginButton.disabled = false;
        loginButton.textContent = "Sign In";
    }
});
