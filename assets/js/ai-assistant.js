const App = window.SmartTodoApp;
App.requireAuth();

let currentConversationId = null;

const aiInput = document.getElementById("aiInput");
const sendAiBtn = document.getElementById("sendAiBtn");
const chatMessages = document.getElementById("chatMessages");
const aiWelcome = document.getElementById("aiWelcome");
const newChatBtn = document.getElementById("newChatBtn");
const conversationList = document.getElementById("conversationList");
const conversationSidebar = document.getElementById("conversationSidebar");
const historyToggleBtn = document.getElementById("historyToggleBtn");

const USER_INITIAL = App.getUserInitial(App.getUserDisplayName());
const BOT_AVATAR_SVG =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
    '<path d="M12 2a4 4 0 0 1 4 4v1h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2v2a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2V6a4 4 0 0 1 4-4z"></path>' +
    '<circle cx="9.5" cy="12" r="1"></circle><circle cx="14.5" cy="12" r="1"></circle></svg>';

async function loadConversations() {
    try {
        const result = await App.apiRequest("../api/ai/list-conversations.php", { method: "GET" });
        if (!result || !result.data.success) return;
        renderConversations(result.data.conversations || []);
    } catch (error) {
        console.error("Conversation loading error:", error);
    }
}

function renderConversations(conversations) {
    conversationList.innerHTML = "";

    if (!conversations.length) {
        conversationList.innerHTML = '<div class="conversation-empty">No conversations yet</div>';
        return;
    }

    conversations.forEach(function (conversation) {
        const item = document.createElement("div");
        item.className = "conversation-item";
        if (Number(conversation.id) === Number(currentConversationId)) {
            item.classList.add("active");
        }
        item.textContent = conversation.title || "New Conversation";
        item.title = conversation.title || "New Conversation";
        item.addEventListener("click", function () {
            if (conversationSidebar) conversationSidebar.classList.remove("open");
            openConversation(conversation.id);
        });
        conversationList.appendChild(item);
    });
}

async function createConversation(title) {
    try {
        const result = await App.apiRequest("../api/ai/create-conversation.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ title: title || "New Conversation" })
        });
        if (!result || !result.data.success) {
            throw new Error((result && result.data.message) || "Failed to create conversation");
        }
        currentConversationId = result.data.conversation.id;
        await loadConversations();
        return result.data.conversation;
    } catch (error) {
        console.error("Create conversation error:", error);
        App.showToast("Unable to start conversation.", "error");
        return null;
    }
}

async function openConversation(conversationId) {
    currentConversationId = conversationId;
    chatMessages.innerHTML = "";

    try {
        const result = await App.apiRequest(
            "../api/ai/get-messages.php?conversation_id=" + encodeURIComponent(conversationId),
            { method: "GET" }
        );
        if (!result || !result.data.success) {
            throw new Error((result && result.data.message) || "Failed to load messages");
        }

        const messages = result.data.messages || [];
        if (!messages.length) {
            if (aiWelcome) {
                chatMessages.appendChild(aiWelcome);
                aiWelcome.style.display = "block";
            }
        } else {
            if (aiWelcome) aiWelcome.style.display = "none";
            messages.forEach(function (msg) {
                addMessage(msg.role, msg.message);
            });
        }

        await loadConversations();
    } catch (error) {
        console.error("Open conversation error:", error);
        App.showToast("Unable to load messages.", "error");
    }
}

function formatAIMessage(text) {
    let html = App.escapeHTML(text || "");

    html = html.replace(/^### (.+)$/gm, "<h3>$1</h3>");
    html = html.replace(/^## (.+)$/gm, "<h2>$1</h2>");
    html = html.replace(/^# (.+)$/gm, "<h1>$1</h1>");
    html = html.replace(/`([^`]+)`/g, "<code>$1</code>");
    html = html.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
    html = html.replace(/^[•*-] (.+)$/gm, "<li>$1</li>");
    html = html.replace(/^\d+\.\s(.+)$/gm, "<li>$1</li>");
    html = html.replace(/^---$/gm, "<hr>");
    html = html.replace(/((?:<li>.*?<\/li>\s*)+)/gs, "<ul>$1</ul>");
    html = html.replace(/\n{2,}/g, "<br><br>");
    html = html.replace(/\n/g, "<br>");

    return html;
}

function addMessage(role, text, isTyping) {
    const message = document.createElement("div");
    message.className = "message " + role;

    const avatarHtml = role === "user" ? App.escapeHTML(USER_INITIAL) : BOT_AVATAR_SVG;
    let contentHtml;
    if (isTyping) {
        contentHtml = '<div class="typing-dots"><span></span><span></span><span></span></div>';
    } else if (role === "assistant") {
        contentHtml = formatAIMessage(text);
    } else {
        contentHtml = App.escapeHTML(text).replace(/\n/g, "<br>");
    }

    message.innerHTML =
        '<div class="message-avatar">' + avatarHtml + "</div>" +
        '<div class="message-content">' + contentHtml + "</div>";

    chatMessages.appendChild(message);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    return message;
}

async function sendMessage() {
    const message = aiInput.value.trim();
    if (!message) return;

    sendAiBtn.disabled = true;
    if (aiWelcome) aiWelcome.style.display = "none";

    if (!currentConversationId) {
        const conversation = await createConversation(message.slice(0, 42));
        if (!conversation) {
            sendAiBtn.disabled = false;
            return;
        }
    }

    addMessage("user", message);
    aiInput.value = "";
    aiInput.style.height = "auto";

    const loadingEl = addMessage("assistant", "", true);

    try {
        const result = await App.apiRequest("../api/ai/send-message.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                conversation_id: currentConversationId,
                message: message
            })
        });

        if (loadingEl) loadingEl.remove();
        if (!result) return;

        if (!result.response.ok || !result.data.success) {
            let errorMessage = result.data.message || "AI request failed.";
            if (result.data.error && result.data.error.error && result.data.error.error.message) {
                errorMessage += "\n\n" + result.data.error.error.message;
            } else if (result.data.error && result.data.error.message) {
                errorMessage += "\n\n" + result.data.error.message;
            }
            addMessage("assistant", errorMessage);
            return;
        }

        addMessage("assistant", result.data.assistant_message);
        await loadConversations();
    } catch (error) {
        console.error("Send message error:", error);
        if (loadingEl) loadingEl.remove();
        addMessage("assistant", "Unable to connect to the AI service right now. Please try again.");
    } finally {
        sendAiBtn.disabled = false;
        aiInput.focus();
    }
}

aiInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter" && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
});

sendAiBtn.addEventListener("click", sendMessage);

aiInput.addEventListener("input", function () {
    this.style.height = "auto";
    this.style.height = Math.min(this.scrollHeight, 140) + "px";
});

document.querySelectorAll(".suggestion-card").forEach(function (card) {
    card.addEventListener("click", function () {
        aiInput.value = this.getAttribute("data-prompt") || "";
        sendMessage();
    });
});

newChatBtn.addEventListener("click", function () {
    currentConversationId = null;
    chatMessages.innerHTML = "";
    if (aiWelcome) {
        chatMessages.appendChild(aiWelcome);
        aiWelcome.style.display = "block";
    }
    aiInput.value = "";
    aiInput.style.height = "auto";
    aiInput.focus();
    loadConversations();
});

if (historyToggleBtn && conversationSidebar) {
    historyToggleBtn.addEventListener("click", function () {
        conversationSidebar.classList.toggle("open");
    });
}

document.addEventListener("DOMContentLoaded", loadConversations);
