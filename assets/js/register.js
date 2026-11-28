const registerForm = document.getElementById("registerForm");
const registerMessage = document.getElementById("registerMessage");
const registerButton = document.getElementById("registerButton");

document.querySelectorAll("[data-toggle-password]").forEach(function (btn) {
    btn.addEventListener("click", function () {
        const target = document.getElementById(btn.getAttribute("data-toggle-password"));
        if (!target) return;
        const show = target.type === "password";
        target.type = show ? "text" : "password";
        btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
});

function setRegisterMessage(text, type) {
    registerMessage.textContent = text;
    registerMessage.className = "auth-message" + (type ? " " + type : "");
}

registerForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const fullName = document.getElementById("full_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    if (!fullName) {
        setRegisterMessage("Full name is required.", "error");
        return;
    }

    if (password.length < 8) {
        setRegisterMessage("Password must be at least 8 characters long.", "error");
        return;
    }

    if (password !== confirmPassword) {
        setRegisterMessage("Passwords do not match.", "error");
        return;
    }

    setRegisterMessage("Creating your account...", "");
    registerButton.disabled = true;
    registerButton.textContent = "Creating account...";

    try {
        const response = await fetch("../auth/register.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                full_name: fullName,
                email: email,
                password: password
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            setRegisterMessage(data.message || "Registration failed.", "error");
            return;
        }

        setRegisterMessage(
            "Account created successfully! Check your email to verify, then sign in.",
            "success"
        );
        registerForm.reset();
    } catch (error) {
        console.error("Registration error:", error);
        setRegisterMessage("Unable to connect to server. Please try again.", "error");
    } finally {
        registerButton.disabled = false;
        registerButton.textContent = "Create Account";
    }
});
