const App = window.SmartTodoApp;
App.requireAuth();

let allTasks = [];
let filteredTasks = [];
let projectLookup = {};
let activeSubtasks = [];

const taskList = document.getElementById("taskList");
const taskCount = document.getElementById("taskCount");
const totalCount = document.getElementById("totalCount");
const todoCount = document.getElementById("todoCount");
const progressCount = document.getElementById("progressCount");
const completedCount = document.getElementById("completedCount");

const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const priorityFilter = document.getElementById("priorityFilter");
const projectFilter = document.getElementById("projectFilter");
const sortFilter = document.getElementById("sortFilter");
const refreshTasksBtn = document.getElementById("refreshTasks");

const taskModal = document.getElementById("taskModal");
const taskForm = document.getElementById("taskForm");
const taskProject = document.getElementById("taskProject");
const taskMessage = document.getElementById("taskMessage");

const editTaskModal = document.getElementById("editTaskModal");
const editTaskForm = document.getElementById("editTaskForm");
const editTaskMessage = document.getElementById("editTaskMessage");
const subtaskListEl = document.getElementById("subtaskList");
const subtaskProgressEl = document.getElementById("subtaskProgress");
const newSubtaskInput = document.getElementById("newSubtaskInput");
const addSubtaskBtn = document.getElementById("addSubtaskBtn");

function setMsg(el, text, type) {
    if (!el) return;
    el.textContent = text;
    el.className = "form-message" + (type ? " " + type : "");
}

function populateProjectDropdowns(projects) {
    projectLookup = {};
    const filterOpts = ['<option value="all">All Projects</option>'];
    const formOpts = ['<option value="">No project</option>'];

    (projects || []).forEach(function (p) {
        const name = p.name || "Untitled Project";
        projectLookup[String(p.id)] = name;
        filterOpts.push('<option value="' + App.escapeHTML(p.id) + '">' + App.escapeHTML(name) + "</option>");
        formOpts.push('<option value="' + App.escapeHTML(p.id) + '">' + App.escapeHTML(name) + "</option>");
    });

    const prevFilter = projectFilter.value;
    projectFilter.innerHTML = filterOpts.join("");
    if (prevFilter) projectFilter.value = prevFilter;
    taskProject.innerHTML = formOpts.join("");
}

async function loadTasks() {
    taskList.innerHTML = '<div class="empty-state"><p>Loading tasks...</p></div>';

    try {
        const [tasksRes, projectsRes] = await Promise.all([
            App.apiRequest("../api/tasks/list.php", { method: "GET" }),
            App.apiRequest("../api/projects/list.php", { method: "GET" })
        ]);
        if (!tasksRes) return;

        if (!tasksRes.response.ok || !tasksRes.data.success) {
            throw new Error(tasksRes.data.message || "Failed to load tasks");
        }

        if (projectsRes && projectsRes.data.success) {
            populateProjectDropdowns(projectsRes.data.projects || projectsRes.data.data || []);
        }

        allTasks = tasksRes.data.tasks || tasksRes.data.data || [];
        updateStats();
        applyFilters();
    } catch (error) {
        console.error(error);
        taskList.innerHTML =
            '<div class="empty-state">' +
            "<h3>Unable to load tasks</h3>" +
            "<p>" + App.escapeHTML(error.message) + "</p>" +
            "</div>";
    }
}

function updateStats() {
    totalCount.textContent = allTasks.length;
    todoCount.textContent = allTasks.filter(function (t) { return t.status === "todo"; }).length;
    progressCount.textContent = allTasks.filter(function (t) { return t.status === "in_progress"; }).length;
    completedCount.textContent = allTasks.filter(function (t) { return t.status === "completed"; }).length;
}

function applyFilters() {
    const query = searchInput.value.trim().toLowerCase();
    const status = statusFilter.value;
    const priority = priorityFilter.value;
    const project = projectFilter.value;

    filteredTasks = allTasks.filter(function (task) {
        const title = (task.title || "").toLowerCase();
        const desc = (task.description || "").toLowerCase();
        const matchSearch = !query || title.includes(query) || desc.includes(query);
        const matchStatus = status === "all" || task.status === status;
        const matchPriority = priority === "all" || task.priority === priority;
        const matchProject = project === "all" || String(task.project_id || "") === String(project);
        return matchSearch && matchStatus && matchPriority && matchProject;
    });

    sortTasks();
    displayTasks();
}

function sortTasks() {
    const sort = sortFilter.value;
    if (sort === "created") {
        filteredTasks.sort(function (a, b) {
            return new Date(b.created_at || 0) - new Date(a.created_at || 0);
        });
    } else if (sort === "due") {
        filteredTasks.sort(function (a, b) {
            if (!a.due_date && !b.due_date) return 0;
            if (!a.due_date) return 1;
            if (!b.due_date) return -1;
            return new Date(a.due_date) - new Date(b.due_date);
        });
    } else if (sort === "priority") {
        const order = { high: 1, medium: 2, low: 3 };
        filteredTasks.sort(function (a, b) {
            return (order[a.priority] || 4) - (order[b.priority] || 4);
        });
    } else if (sort === "title") {
        filteredTasks.sort(function (a, b) {
            return (a.title || "").localeCompare(b.title || "");
        });
    }
}

function formatStatusLabel(status) {
    if (status === "in_progress") return "In Progress";
    if (status === "completed") return "Completed";
    return "To Do";
}

function displayTasks() {
    taskCount.textContent = filteredTasks.length + (filteredTasks.length === 1 ? " task" : " tasks");

    if (!filteredTasks.length) {
        taskList.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></div>' +
            "<h3>No matching tasks</h3>" +
            "<p>Try adjusting your search filters or create a new task.</p>" +
            "</div>";
        return;
    }

    taskList.innerHTML = filteredTasks.map(function (task) {
        const status = task.status || "todo";
        const priority = task.priority || "medium";
        const completed = status === "completed";
        const overdue = App.isOverdue(task.due_date, status);
        const projectName = task.project_id ? projectLookup[String(task.project_id)] : "";

        let dueText = "";
        if (task.due_date) {
            dueText = App.formatDate(task.due_date);
            if (task.due_time) dueText += " · " + App.formatTime(task.due_time);
            if (overdue) dueText += " (Overdue)";
        }

        return (
            '<div class="task-item' + (completed ? " completed" : "") + '">' +
                '<button type="button" class="task-check-btn' + (completed ? " completed" : "") + '" ' +
                    'onclick="toggleTask(' + Number(task.id) + ', \'' + App.escapeHTML(status) + '\')" ' +
                    'title="' + (completed ? "Mark as to do" : "Complete task") + '">' +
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
                        (dueText ? '<span class="due-pill' + (overdue ? " overdue" : "") + '">' + App.escapeHTML(dueText) + "</span>" : "") +
                    "</div>" +
                "</div>" +
                '<div class="task-actions">' +
                    '<button type="button" class="task-action-btn" onclick="openEditTask(' + Number(task.id) + ')" title="Edit task">' +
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

async function toggleTask(taskId, currentStatus) {
    const newStatus = currentStatus === "completed" ? "todo" : "completed";
    try {
        const result = await App.apiRequest("../api/tasks/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: taskId, status: newStatus })
        });
        if (!result) return;

        if (!result.response.ok || !result.data.success) {
            throw new Error(result.data.message || "Failed to update task");
        }

        App.showToast(newStatus === "completed" ? "Task completed" : "Task reopened", "success");
        await loadTasks();
    } catch (error) {
        App.showToast(error.message, "error");
    }
}

document.getElementById("openTaskModal").addEventListener("click", function () {
    taskForm.reset();
    setMsg(taskMessage, "", "");
    taskModal.classList.add("show");
    document.getElementById("taskTitle").focus();
});

function closeTaskModal() {
    taskModal.classList.remove("show");
}

document.getElementById("closeTaskModal").addEventListener("click", closeTaskModal);
document.getElementById("cancelTaskButton").addEventListener("click", closeTaskModal);

taskForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    setMsg(taskMessage, "Creating task...", "");

    const payload = {
        title: document.getElementById("taskTitle").value.trim(),
        description: document.getElementById("taskDescription").value.trim() || null,
        priority: document.getElementById("taskPriority").value,
        status: document.getElementById("taskStatus").value,
        due_date: document.getElementById("taskDueDate").value || null,
        due_time: document.getElementById("taskDueTime").value || null
    };
    if (taskProject.value) payload.project_id = Number(taskProject.value);

    try {
        const result = await App.apiRequest("../api/tasks/create.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (!result) return;

        if (!result.response.ok || !result.data.success) {
            throw new Error(result.data.message || "Failed to create task");
        }

        closeTaskModal();
        App.showToast("Task created", "success");
        await loadTasks();
    } catch (error) {
        setMsg(taskMessage, error.message, "error");
    }
});

async function loadSubtasks(taskId) {
    subtaskListEl.innerHTML = '<p class="subtask-empty">Loading subtasks...</p>';
    subtaskProgressEl.textContent = "0/0";

    try {
        const result = await App.apiRequest(
            "../api/subtasks/list.php?task_id=" + encodeURIComponent(taskId),
            { method: "GET" }
        );
        if (!result || !result.data.success) {
            subtaskListEl.innerHTML = '<p class="subtask-empty">Unable to load subtasks.</p>';
            return;
        }
        activeSubtasks = result.data.subtasks || [];
        renderSubtasks();
    } catch (error) {
        subtaskListEl.innerHTML = '<p class="subtask-empty">Unable to load subtasks.</p>';
    }
}

function renderSubtasks() {
    const done = activeSubtasks.filter(function (s) { return !!s.is_completed; }).length;
    subtaskProgressEl.textContent = done + "/" + activeSubtasks.length;

    if (!activeSubtasks.length) {
        subtaskListEl.innerHTML = '<p class="subtask-empty">No subtasks yet. Add a step above.</p>';
        return;
    }

    subtaskListEl.innerHTML = activeSubtasks.map(function (sub) {
        const checked = sub.is_completed ? "checked" : "";
        return (
            '<div class="subtask-item' + (sub.is_completed ? " done" : "") + '">' +
                '<input type="checkbox" ' + checked + ' onchange="toggleSubtask(' + Number(sub.id) + ', ' + (!sub.is_completed) + ')">' +
                "<span>" + App.escapeHTML(sub.title) + "</span>" +
                '<button type="button" class="subtask-delete-btn" onclick="removeSubtask(' + Number(sub.id) + ')" title="Delete subtask">×</button>' +
            "</div>"
        );
    }).join("");
}

addSubtaskBtn.addEventListener("click", async function () {
    const taskId = document.getElementById("editTaskId").value;
    const title = newSubtaskInput.value.trim();
    if (!taskId || !title) return;

    addSubtaskBtn.disabled = true;
    try {
        const result = await App.apiRequest("../api/subtasks/create.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ task_id: Number(taskId), title: title })
        });
        if (!result) return;
        if (!result.data.success) {
            App.showToast(result.data.message || "Failed to add subtask.", "error");
            return;
        }
        newSubtaskInput.value = "";
        await loadSubtasks(taskId);
    } finally {
        addSubtaskBtn.disabled = false;
    }
});

newSubtaskInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
        addSubtaskBtn.click();
    }
});

async function toggleSubtask(subtaskId, completed) {
    const taskId = document.getElementById("editTaskId").value;
    const result = await App.apiRequest("../api/subtasks/update.php", {
        method: "PATCH",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: subtaskId, is_completed: completed })
    });
    if (result && result.data.success) {
        await loadSubtasks(taskId);
    }
}

async function removeSubtask(subtaskId) {
    const taskId = document.getElementById("editTaskId").value;
    const result = await App.apiRequest("../api/subtasks/delete.php", {
        method: "DELETE",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: subtaskId })
    });
    if (result && result.data.success) {
        await loadSubtasks(taskId);
    }
}

function openEditTask(taskId) {
    const task = allTasks.find(function (item) {
        return Number(item.id) === Number(taskId);
    });
    if (!task) return;

    document.getElementById("editTaskId").value = task.id;
    document.getElementById("editTaskTitle").value = task.title || "";
    document.getElementById("editTaskDescription").value = task.description || "";
    document.getElementById("editTaskPriority").value = task.priority || "medium";
    document.getElementById("editTaskStatus").value = task.status || "todo";
    document.getElementById("editTaskDueDate").value = task.due_date || "";
    document.getElementById("editTaskDueTime").value = task.due_time ? String(task.due_time).slice(0, 5) : "";
    newSubtaskInput.value = "";
    setMsg(editTaskMessage, "", "");
    editTaskModal.classList.add("show");
    loadSubtasks(task.id);
}

function closeEditTaskModal() {
    editTaskModal.classList.remove("show");
}

document.getElementById("closeEditTaskModal").addEventListener("click", closeEditTaskModal);
document.getElementById("cancelEditTaskButton").addEventListener("click", closeEditTaskModal);

editTaskForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    setMsg(editTaskMessage, "Saving changes...", "");

    const payload = {
        id: document.getElementById("editTaskId").value,
        title: document.getElementById("editTaskTitle").value.trim(),
        description: document.getElementById("editTaskDescription").value.trim() || null,
        priority: document.getElementById("editTaskPriority").value,
        status: document.getElementById("editTaskStatus").value,
        due_date: document.getElementById("editTaskDueDate").value || null,
        due_time: document.getElementById("editTaskDueTime").value || null
    };

    try {
        const result = await App.apiRequest("../api/tasks/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        if (!result) return;

        if (!result.response.ok || !result.data.success) {
            throw new Error(result.data.message || "Failed to update task");
        }

        closeEditTaskModal();
        App.showToast("Task updated", "success");
        await loadTasks();
    } catch (error) {
        setMsg(editTaskMessage, error.message, "error");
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

        if (!result.response.ok || !result.data.success) {
            throw new Error(result.data.message || "Failed to delete task");
        }

        App.showToast("Task deleted", "success");
        await loadTasks();
    } catch (error) {
        App.showToast(error.message, "error");
    }
}

searchInput.addEventListener("input", applyFilters);
statusFilter.addEventListener("change", applyFilters);
priorityFilter.addEventListener("change", applyFilters);
projectFilter.addEventListener("change", applyFilters);
sortFilter.addEventListener("change", applyFilters);
refreshTasksBtn.addEventListener("click", loadTasks);

window.addEventListener("click", function (event) {
    if (event.target === taskModal) closeTaskModal();
    if (event.target === editTaskModal) closeEditTaskModal();
});

window.toggleTask = toggleTask;
window.openEditTask = openEditTask;
window.deleteTask = deleteTask;
window.toggleSubtask = toggleSubtask;
window.removeSubtask = removeSubtask;

loadTasks();
