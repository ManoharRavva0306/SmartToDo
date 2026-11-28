const App = window.SmartTodoApp;
App.requireAuth();

const API_BASE = "../api/notifications/";
let notifications = [];
let activeFilter = "all";

const notificationList = document.getElementById("notificationList");
const notificationCount = document.getElementById("notificationCount");
const totalNotificationsEl = document.getElementById("totalNotifications");
const unreadNotificationsEl = document.getElementById("unreadNotifications");
const readNotificationsEl = document.getElementById("readNotifications");
const markAllReadBtn = document.getElementById("markAllReadBtn");
const refreshBtn = document.getElementById("refreshNotificationsBtn");

function getNotificationSvg(type) {
    switch (String(type || "").toLowerCase()) {
        case "task":
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>';
        case "reminder":
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>';
        case "project":
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>';
        case "warning":
        case "error":
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
        default:
            return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>';
    }
}

async function loadNotifications() {
    notificationList.innerHTML = '<div class="empty-state"><p>Loading notifications...</p></div>';

    try {
        const result = await App.apiRequest(API_BASE + "list.php", { method: "GET" });
        if (!result) return;

        if (!result.response.ok || result.data.success === false) {
            throw new Error(result.data.message || "Failed to load notifications");
        }

        notifications = result.data.notifications || result.data.data || [];
        updateSummary();
        displayNotifications();
    } catch (error) {
        console.error(error);
        notificationList.innerHTML =
            '<div class="empty-state"><h3>Unable to load notifications</h3><p>' +
            App.escapeHTML(error.message) +
            "</p></div>";
        App.showToast(error.message, "error");
    }
}

function updateSummary() {
    const total = notifications.length;
    const unread = notifications.filter(function (n) { return !n.is_read; }).length;
    const read = total - unread;

    totalNotificationsEl.textContent = total;
    unreadNotificationsEl.textContent = unread;
    readNotificationsEl.textContent = read;
    markAllReadBtn.style.display = unread > 0 ? "inline-flex" : "none";
}

function displayNotifications() {
    const filtered = notifications.filter(function (n) {
        if (activeFilter === "unread") return !n.is_read;
        if (activeFilter === "read") return !!n.is_read;
        return true;
    });

    notificationCount.textContent =
        filtered.length + (filtered.length === 1 ? " notification" : " notifications");

    if (!filtered.length) {
        notificationList.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg></div>' +
            "<h3>No notifications</h3>" +
            "<p>" + (activeFilter === "all" ? "You're all caught up." : "No " + activeFilter + " notifications found.") + "</p>" +
            "</div>";
        return;
    }

    notificationList.innerHTML = filtered.map(function (notification) {
        const isUnread = !notification.is_read;
        return (
            '<div class="notification-card' + (isUnread ? " unread" : "") + '">' +
                '<div class="notification-icon">' + getNotificationSvg(notification.type) + "</div>" +
                '<div class="notification-content">' +
                    '<div class="notification-title-row">' +
                        '<span class="notification-title">' + App.escapeHTML(notification.title || "Notification") + "</span>" +
                        (isUnread ? '<span class="unread-dot"></span>' : "") +
                    "</div>" +
                    '<p class="notification-message">' + App.escapeHTML(notification.message || "") + "</p>" +
                    '<div class="notification-meta">' +
                        '<span class="notification-type">' + App.escapeHTML(notification.type || "general") + "</span>" +
                        '<span class="notification-time">' + App.escapeHTML(App.formatDateTime(notification.created_at)) + "</span>" +
                    "</div>" +
                "</div>" +
                '<div class="notification-actions">' +
                    (isUnread
                        ? '<button type="button" class="btn btn-sm mark-read-btn" onclick="markAsRead(' + Number(notification.id) + ')">Mark Read</button>'
                        : "") +
                    '<button type="button" class="btn btn-sm delete-notification-btn" onclick="deleteNotification(' + Number(notification.id) + ')">Delete</button>' +
                "</div>" +
            "</div>"
        );
    }).join("");
}

async function markAsRead(id) {
    try {
        const result = await App.apiRequest(API_BASE + "read.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        if (!result) return;

        if (!result.response.ok || result.data.success === false) {
            throw new Error(result.data.message || "Failed to mark notification as read");
        }

        App.showToast("Marked as read", "success");
        await loadNotifications();
    } catch (error) {
        App.showToast(error.message, "error");
    }
}

async function markAllAsRead() {
    const unread = notifications.filter(function (n) { return !n.is_read; });
    if (!unread.length) return;

    markAllReadBtn.disabled = true;
    try {
        await Promise.all(unread.map(function (n) {
            return App.apiRequest(API_BASE + "read.php", {
                method: "PATCH",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: n.id })
            });
        }));
        App.showToast("All notifications marked as read", "success");
        await loadNotifications();
    } catch (error) {
        App.showToast("Some notifications could not be updated.", "error");
    } finally {
        markAllReadBtn.disabled = false;
    }
}

async function deleteNotification(id) {
    if (!confirm("Are you sure you want to delete this notification?")) return;

    try {
        const result = await App.apiRequest(API_BASE + "delete.php", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        if (!result) return;

        if (!result.response.ok || result.data.success === false) {
            throw new Error(result.data.message || "Failed to delete notification");
        }

        App.showToast("Notification deleted", "success");
        await loadNotifications();
    } catch (error) {
        App.showToast(error.message, "error");
    }
}

document.querySelectorAll(".filter-tab").forEach(function (tab) {
    tab.addEventListener("click", function () {
        document.querySelectorAll(".filter-tab").forEach(function (t) {
            t.classList.remove("active");
        });
        tab.classList.add("active");
        activeFilter = tab.getAttribute("data-filter") || "all";
        displayNotifications();
    });
});

refreshBtn.addEventListener("click", loadNotifications);
markAllReadBtn.addEventListener("click", markAllAsRead);

window.markAsRead = markAsRead;
window.deleteNotification = deleteNotification;
window.loadNotifications = loadNotifications;

loadNotifications();
