const App = window.SmartTodoApp;
App.requireAuth();

let currentTasks = [];
let projectLookup = {};

const taskList = document.getElementById("taskList");
const upcomingTasksEl = document.getElementById("upcomingTasks");
const welcomeMessage = document.getElementById("welcomeMessage");
const todaySubtitle = document.getElementById("todaySubtitle");
const userAvatar = document.getElementById("userAvatar");
const notificationDot = document.getElementById("notificationDot");

const taskModal = document.getElementById("taskModal");
const addTaskButton = document.getElementById("addTaskButton");
const closeTaskModal = document.getElementById("closeTaskModal");
const cancelTaskButton = document.getElementById("cancelTaskButton");
const taskForm = document.getElementById("taskForm");
const taskMessage = document.getElementById("taskMessage");
const taskProjectSelect = document.getElementById("taskProject");

const editTaskModal = document.getElementById("editTaskModal");
const editTaskForm = document.getElementById("editTaskForm");
const editTaskMessage = document.getElementById("editTaskMessage");
const closeEditTaskModal = document.getElementById("closeEditTaskModal");
const cancelEditTaskButton = document.getElementById("cancelEditTaskButton");

function initHeaderUser() {
    const user = App.getStoredUser();
    const name = App.getUserDisplayName(user);
    const hour = new Date().getHours();
    const greeting = hour < 12 ? "Good morning" : hour < 18 ? "Good afternoon" : "Good evening";

    if (welcomeMessage) {
        welcomeMessage.textContent = user ? greeting + ", " + name + "!" : "Welcome back!";
    }
    if (todaySubtitle) {
        todaySubtitle.textContent = new Date().toLocaleDateString("en-US", {
            weekday: "long",
            month: "long",
            day: "numeric",
            year: "numeric"
        });
    }
    if (userAvatar) {
        userAvatar.textContent = App.getUserInitial(name);
    }
}

function setFormMessage(el, text, type) {
    if (!el) return;
    el.textContent = text;
    el.className = "form-message" + (type ? " " + type : "");
}

function populateProjects(projects) {
    projectLookup = {};
    (projects || []).forEach(function (project) {
        projectLookup[String(project.id)] = project.name || "Untitled Project";
    });

    if (!taskProjectSelect) return;
    const options = ['<option value="">No project</option>'];
    (projects || []).forEach(function (project) {
        options.push(
            '<option value="' + App.escapeHTML(project.id) + '">' +
            App.escapeHTML(project.name || "Untitled Project") +
            "</option>"
        );
    });
    taskProjectSelect.innerHTML = options.join("");
}

function updateStatistics(data) {
    const stats = data.statistics || {};
    const total = stats.total_tasks ?? 0;
    const completed = stats.completed_tasks ?? 0;
    const inProgress = stats.in_progress_tasks ?? 0;
    const highPriority = stats.high_priority_tasks ?? 0;
    const pct = Math.round(stats.completion_percentage ?? (total > 0 ? (completed / total) * 100 : 0));

    document.getElementById("totalTasks").textContent = total;
    document.getElementById("completedTasks").textContent = completed;
    document.getElementById("inProgressTasks").textContent = inProgress;
    document.getElementById("highPriorityTasks").textContent = highPriority;
    document.getElementById("completionPercent").textContent = pct + "%";
}

function formatStatusLabel(status) {
    if (status === "in_progress") return "In Progress";
    if (status === "completed") return "Completed";
    return "To Do";
}

function displayTasks(tasks) {
    currentTasks = tasks || [];

    if (!currentTasks.length) {
        taskList.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></div>' +
            "<h3>No tasks yet</h3>" +
            "<p>Create your first task to start organizing your day.</p>" +
            "</div>";
        return;
    }

    taskList.innerHTML = currentTasks.slice(0, 8).map(function (task) {
        const priority = task.priority || "medium";
        const status = task.status || "todo";
        const completed = status === "completed";
        const overdue = App.isOverdue(task.due_date, status);
        const projectName = task.project_id ? projectLookup[String(task.project_id)] : "";

        let dueText = "No deadline";
        if (task.due_date) {
            dueText = App.formatDate(task.due_date);
            if (task.due_time) dueText += " · " + App.formatTime(task.due_time);
            if (overdue) dueText += " (Overdue)";
        }

        return (
            '<div class="task-item' + (completed ? " completed" : "") + '">' +
                '<button type="button" class="task-check-btn' + (completed ? " completed" : "") + '" ' +
                    'onclick="toggleTask(' + Number(task.id) + ', \'' + App.escapeHTML(status) + '\')" ' +
                    'title="' + (completed ? "Mark as to do" : "Mark as completed") + '">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>' +
                "</button>" +
                '<div class="task-content">' +
                    '<div class="task-title">' + App.escapeHTML(task.title) + "</div>" +
                    (task.description ? '<p class="task-description">' + App.escapeHTML(task.description) + "</p>" : "") +
                    '<div class="task-meta">' +
                        '<span class="badge priority-' + App.escapeHTML(priority) + '">' + App.escapeHTML(priority.charAt(0).toUpperCase() + priority.slice(1)) + "</span>" +
                        '<span class="badge status-' + App.escapeHTML(status) + '">' + App.escapeHTML(formatStatusLabel(status)) + "</span>" +
                        (projectName
                            ? '<a class="badge project-pill" href="project-details.php?id=' + encodeURIComponent(task.project_id) + '">' + App.escapeHTML(projectName) + "</a>"
                            : "") +
                        '<span class="due-pill' + (overdue ? " overdue" : "") + '">' + App.escapeHTML(dueText) + "</span>" +
                    "</div>" +
                "</div>" +
                '<div class="task-actions">' +
                    '<button type="button" class="task-action-btn" onclick="editTask(' + Number(task.id) + ')" title="Edit task">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>' +
                    "</button>" +
                    '<button type="button" class="task-action-btn delete" onclick="deleteTask(' + Number(task.id) + ')" title="Delete task">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>' +
                    "</button>" +
                "</div>" +
            "</div>"
        );
    }).join("");
}

function displayUpcomingTasks(tasks) {
    const items = tasks || [];
    if (!items.length) {
        upcomingTasksEl.innerHTML =
            '<div class="empty-state">' +
            "<p>No upcoming deadlines scheduled.</p>" +
            "</div>";
        return;
    }

    upcomingTasksEl.innerHTML = items.slice(0, 6).map(function (task) {
        const priority = task.priority || "medium";
        let dueText = task.due_date ? App.formatDate(task.due_date) : "No date";
        if (task.due_time) dueText += " at " + App.formatTime(task.due_time);

        return (
            '<div class="upcoming-item">' +
                '<div class="upcoming-item-left">' +
                    '<div class="upcoming-title">' + App.escapeHTML(task.title) + "</div>" +
                    '<div class="upcoming-date">' + App.escapeHTML(dueText) + "</div>" +
                "</div>" +
                '<span class="badge priority-' + App.escapeHTML(priority) + '">' + App.escapeHTML(priority) + "</span>" +
            "</div>"
        );
    }).join("");
}

async function loadUnreadIndicator() {
    try {
        const result = await App.apiRequest("../api/notifications/list.php", { method: "GET" });
        if (!result || !result.data.success) return;
        const list = result.data.notifications || [];
        const hasUnread = list.some(function (n) { return !n.is_read; });
        if (notificationDot) {
            notificationDot.classList.toggle("visible", hasUnread);
        }
    } catch (error) {
        // Non-critical indicator
    }
}

async function loadDashboard() {
    try {
        const result = await App.apiRequest("../api/dashboard/index.php", { method: "GET" });
        if (!result) return;

        if (!result.data.success) {
            taskList.innerHTML = '<div class="empty-state"><p>' + App.escapeHTML(result.data.message || "Unable to load dashboard.") + "</p></div>";
            return;
        }

        populateProjects(result.data.projects || []);
        updateStatistics(result.data);
        displayTasks(result.data.tasks || []);
        displayUpcomingTasks(result.data.upcoming_tasks || []);
    } catch (error) {
        console.error("Dashboard load failed:", error);
        taskList.innerHTML = '<div class="empty-state"><p>' + App.escapeHTML(error.message || "Unable to connect to server.") + "</p></div>";
    }
}

function openAddModal() {
    taskForm.reset();
    setFormMessage(taskMessage, "", "");
    taskModal.classList.add("show");
    document.getElementById("taskTitle").focus();
}

function closeAddModal() {
    taskModal.classList.remove("show");
    taskForm.reset();
    setFormMessage(taskMessage, "", "");
}

addTaskButton.addEventListener("click", openAddModal);
closeTaskModal.addEventListener("click", closeAddModal);
cancelTaskButton.addEventListener("click", closeAddModal);
taskModal.addEventListener("click", function (event) {
    if (event.target === taskModal) closeAddModal();
});

taskForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const title = document.getElementById("taskTitle").value.trim();
    const description = document.getElementById("taskDescription").value.trim();
    const priority = document.getElementById("taskPriority").value;
    const projectId = taskProjectSelect.value;
    const dueDate = document.getElementById("taskDueDate").value;
    const dueTime = document.getElementById("taskDueTime").value;

    if (!title) {
        setFormMessage(taskMessage, "Task title is required.", "error");
        return;
    }

    setFormMessage(taskMessage, "Creating task...", "");

    try {
        const payload = {
            title: title,
            description: description || null,
            priority: priority,
            due_date: dueDate || null,
            due_time: dueTime || null
        };
        if (projectId) payload.project_id = Number(projectId);

        const result = await App.apiRequest("../api/tasks/create.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (!result) return;

        if (!result.data.success) {
            setFormMessage(taskMessage, result.data.message || "Failed to create task.", "error");
            return;
        }

        closeAddModal();
        App.showToast("Task created", "success");
        await loadDashboard();
    } catch (error) {
        setFormMessage(taskMessage, error.message || "Unable to connect to server.", "error");
    }
});

async function toggleTask(taskId, currentStatus) {
    try {
        const isCompleting = currentStatus !== "completed";
        const url = isCompleting ? "../api/tasks/complete.php" : "../api/tasks/update.php";
        const payload = isCompleting ? { id: taskId } : { id: taskId, status: "todo" };

        const result = await App.apiRequest(url, {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (!result) return;

        if (!result.data.success) {
            App.showToast(result.data.message || "Failed to update task.", "error");
            return;
        }

        App.showToast(isCompleting ? "Task completed" : "Task reopened", "success");
        await loadDashboard();
    } catch (error) {
        App.showToast("Unable to update task.", "error");
    }
}

function editTask(taskId) {
    const task = currentTasks.find(function (item) {
        return String(item.id) === String(taskId);
    });
    if (!task) return;

    document.getElementById("editTaskId").value = task.id;
    document.getElementById("editTaskTitle").value = task.title || "";
    document.getElementById("editTaskDescription").value = task.description || "";
    document.getElementById("editTaskPriority").value = task.priority || "medium";
    document.getElementById("editTaskStatus").value = task.status || "todo";
    document.getElementById("editTaskDueDate").value = task.due_date || "";
    document.getElementById("editTaskDueTime").value = task.due_time ? String(task.due_time).slice(0, 5) : "";

    setFormMessage(editTaskMessage, "", "");
    editTaskModal.classList.add("show");
}

function closeEditModal() {
    editTaskModal.classList.remove("show");
    editTaskForm.reset();
    setFormMessage(editTaskMessage, "", "");
}

closeEditTaskModal.addEventListener("click", closeEditModal);
cancelEditTaskButton.addEventListener("click", closeEditModal);
editTaskModal.addEventListener("click", function (event) {
    if (event.target === editTaskModal) closeEditModal();
});

editTaskForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const id = document.getElementById("editTaskId").value;
    const title = document.getElementById("editTaskTitle").value.trim();
    const description = document.getElementById("editTaskDescription").value.trim();
    const priority = document.getElementById("editTaskPriority").value;
    const status = document.getElementById("editTaskStatus").value;
    const dueDate = document.getElementById("editTaskDueDate").value;
    const dueTime = document.getElementById("editTaskDueTime").value;

    if (!title) {
        setFormMessage(editTaskMessage, "Task title is required.", "error");
        return;
    }

    setFormMessage(editTaskMessage, "Saving changes...", "");

    try {
        const result = await App.apiRequest("../api/tasks/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                id: id,
                title: title,
                description: description || null,
                priority: priority,
                status: status,
                due_date: dueDate || null,
                due_time: dueTime || null
            })
        });
        if (!result) return;

        if (!result.data.success) {
            setFormMessage(editTaskMessage, result.data.message || "Failed to update task.", "error");
            return;
        }

        closeEditModal();
        App.showToast("Task updated", "success");
        await loadDashboard();
    } catch (error) {
        setFormMessage(editTaskMessage, error.message || "Unable to connect to server.", "error");
    }
});

async function deleteTask(taskId) {
    if (!confirm("Are you sure you want to delete this task?")) return;

    try {
        const result = await App.apiRequest("../api/tasks/delete.php", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: taskId })
        });
        if (!result) return;

        if (!result.data.success) {
            App.showToast(result.data.message || "Failed to delete task.", "error");
            return;
        }

        App.showToast("Task deleted", "success");
        await loadDashboard();
    } catch (error) {
        App.showToast("Unable to delete task.", "error");
    }
}

window.toggleTask = toggleTask;
window.editTask = editTask;
window.deleteTask = deleteTask;

initHeaderUser();
loadDashboard();
loadUnreadIndicator();
