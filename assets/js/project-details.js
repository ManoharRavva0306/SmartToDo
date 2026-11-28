const App = window.SmartTodoApp;
App.requireAuth();

const urlParams = new URLSearchParams(window.location.search);
const projectId = urlParams.get("id");

if (!projectId) {
    window.location.replace("projects.php");
}

let currentProjectTasks = [];

const projectNameEl = document.getElementById("projectName");
const projectDescriptionEl = document.getElementById("projectDescription");
const projectProgressTextEl = document.getElementById("projectProgressText");
const projectProgressFillEl = document.getElementById("projectProgressFill");
const projectTaskList = document.getElementById("projectTaskList");
const taskCount = document.getElementById("taskCount");

const projectTaskModal = document.getElementById("projectTaskModal");
const addProjectTaskButton = document.getElementById("addProjectTaskButton");
const closeProjectTaskModal = document.getElementById("closeProjectTaskModal");
const cancelProjectTaskButton = document.getElementById("cancelProjectTaskButton");
const projectTaskForm = document.getElementById("projectTaskForm");
const projectTaskMessage = document.getElementById("projectTaskMessage");

const editProjectTaskModal = document.getElementById("editProjectTaskModal");
const editProjectTaskForm = document.getElementById("editProjectTaskForm");
const closeEditProjectTaskModal = document.getElementById("closeEditProjectTaskModal");
const cancelEditProjectTaskButton = document.getElementById("cancelEditProjectTaskButton");
const editProjectTaskMessage = document.getElementById("editProjectTaskMessage");

function setMsg(el, text, type) {
    el.textContent = text;
    el.className = "form-message" + (type ? " " + type : "");
}

function formatStatusLabel(status) {
    if (status === "in_progress") return "In Progress";
    if (status === "completed") return "Completed";
    return "To Do";
}

async function loadProject() {
    try {
        const result = await App.apiRequest("../api/projects/list.php", { method: "GET" });
        if (!result) return;

        if (!result.data.success) {
            projectNameEl.textContent = "Unable to load project";
            projectDescriptionEl.textContent = result.data.message || "Please try again.";
            return;
        }

        const projects = result.data.projects || result.data.data || [];
        const project = projects.find(function (item) {
            return String(item.id) === String(projectId);
        });

        if (!project) {
            window.location.replace("projects.php");
            return;
        }

        document.title = (project.name || "Project") + " | SmartTodo";
        projectNameEl.textContent = project.name || "Untitled Project";
        projectDescriptionEl.textContent = project.description || "No description provided.";
    } catch (error) {
        console.error("Load project error:", error);
        projectNameEl.textContent = "Unable to load project";
    }
}

async function loadProjectTasks() {
    try {
        const result = await App.apiRequest("../api/tasks/list.php", { method: "GET" });
        if (!result) return;

        if (!result.data.success) {
            projectTaskList.innerHTML =
                '<div class="empty-state"><p>' +
                App.escapeHTML(result.data.message || "Unable to load tasks.") +
                "</p></div>";
            return;
        }

        const allTasks = result.data.tasks || result.data.data || [];
        const projectTasks = allTasks.filter(function (task) {
            return String(task.project_id) === String(projectId);
        });

        displayProjectTasks(projectTasks);
    } catch (error) {
        console.error("Load project tasks error:", error);
        projectTaskList.innerHTML =
            '<div class="empty-state"><p>Unable to connect to server.</p></div>';
    }
}

function displayProjectTasks(tasks) {
    currentProjectTasks = tasks || [];
    const total = currentProjectTasks.length;
    const completedTotal = currentProjectTasks.filter(function (t) {
        return t.status === "completed";
    }).length;
    const pct = total > 0 ? Math.round((completedTotal / total) * 100) : 0;

    taskCount.textContent = total + (total === 1 ? " task" : " tasks");
    projectProgressTextEl.textContent = completedTotal + " of " + total + " completed (" + pct + "%)";
    projectProgressFillEl.style.width = pct + "%";

    if (!total) {
        projectTaskList.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></div>' +
            "<h3>No tasks in this project</h3>" +
            "<p>Click \"+ Add Task\" to create the first task for this project.</p>" +
            "</div>";
        return;
    }

    projectTaskList.innerHTML = currentProjectTasks.map(function (task) {
        const status = task.status || "todo";
        const priority = task.priority || "medium";
        const completed = status === "completed";
        const overdue = App.isOverdue(task.due_date, status);

        let dueText = "No deadline";
        if (task.due_date) {
            dueText = App.formatDate(task.due_date);
            if (task.due_time) dueText += " · " + App.formatTime(task.due_time);
            if (overdue) dueText += " (Overdue)";
        }

        return (
            '<div class="task-item' + (completed ? " completed" : "") + '">' +
                '<button type="button" class="task-check-btn' + (completed ? " completed" : "") + '" ' +
                    'onclick="toggleProjectTask(' + Number(task.id) + ', \'' + App.escapeHTML(status) + '\')" ' +
                    'title="' + (completed ? "Mark as to do" : "Complete task") + '">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>' +
                "</button>" +
                '<div class="task-content">' +
                    '<div class="task-title">' + App.escapeHTML(task.title) + "</div>" +
                    (task.description ? '<p class="task-description">' + App.escapeHTML(task.description) + "</p>" : "") +
                    '<div class="task-meta">' +
                        '<span class="badge priority-' + App.escapeHTML(priority) + '">' + App.escapeHTML(priority.charAt(0).toUpperCase() + priority.slice(1)) + "</span>" +
                        '<span class="badge status-' + App.escapeHTML(status) + '">' + App.escapeHTML(formatStatusLabel(status)) + "</span>" +
                        '<span class="due-pill' + (overdue ? " overdue" : "") + '">' + App.escapeHTML(dueText) + "</span>" +
                    "</div>" +
                "</div>" +
                '<div class="task-actions">' +
                    '<button type="button" class="task-action-btn" onclick="editProjectTask(' + Number(task.id) + ')" title="Edit task">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>' +
                    "</button>" +
                    '<button type="button" class="task-action-btn delete" onclick="deleteProjectTask(' + Number(task.id) + ')" title="Delete task">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>' +
                    "</button>" +
                "</div>" +
            "</div>"
        );
    }).join("");
}

function closeAddTaskModal() {
    projectTaskModal.classList.remove("show");
    projectTaskForm.reset();
    setMsg(projectTaskMessage, "", "");
}

addProjectTaskButton.addEventListener("click", function () {
    projectTaskForm.reset();
    setMsg(projectTaskMessage, "", "");
    projectTaskModal.classList.add("show");
    document.getElementById("projectTaskTitle").focus();
});

closeProjectTaskModal.addEventListener("click", closeAddTaskModal);
cancelProjectTaskButton.addEventListener("click", closeAddTaskModal);
projectTaskModal.addEventListener("click", function (event) {
    if (event.target === projectTaskModal) closeAddTaskModal();
});

projectTaskForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const title = document.getElementById("projectTaskTitle").value.trim();
    const description = document.getElementById("projectTaskDescription").value.trim();
    const priority = document.getElementById("projectTaskPriority").value;
    const dueDate = document.getElementById("projectTaskDueDate").value;

    if (!title) {
        setMsg(projectTaskMessage, "Task title is required.", "error");
        return;
    }

    setMsg(projectTaskMessage, "Creating task...", "");

    try {
        const result = await App.apiRequest("../api/tasks/create.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                title: title,
                description: description || null,
                priority: priority,
                due_date: dueDate || null,
                project_id: Number(projectId)
            })
        });
        if (!result) return;

        if (!result.data.success) {
            setMsg(projectTaskMessage, result.data.message || "Failed to create task.", "error");
            return;
        }

        closeAddTaskModal();
        App.showToast("Task added to project", "success");
        await loadProjectTasks();
    } catch (error) {
        setMsg(projectTaskMessage, error.message || "Unable to connect to server.", "error");
    }
});

async function toggleProjectTask(taskId, currentStatus) {
    const isCompleting = currentStatus !== "completed";
    const url = isCompleting ? "../api/tasks/complete.php" : "../api/tasks/update.php";
    const payload = isCompleting ? { id: taskId } : { id: taskId, status: "todo" };

    try {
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
        await loadProjectTasks();
    } catch (error) {
        App.showToast("Unable to update task.", "error");
    }
}

function editProjectTask(taskId) {
    const task = currentProjectTasks.find(function (item) {
        return String(item.id) === String(taskId);
    });
    if (!task) return;

    document.getElementById("editProjectTaskId").value = task.id;
    document.getElementById("editProjectTaskTitle").value = task.title || "";
    document.getElementById("editProjectTaskDescription").value = task.description || "";
    document.getElementById("editProjectTaskPriority").value = task.priority || "medium";
    document.getElementById("editProjectTaskStatus").value = task.status || "todo";
    document.getElementById("editProjectTaskDueDate").value = task.due_date || "";
    document.getElementById("editProjectTaskDueTime").value = task.due_time
        ? String(task.due_time).slice(0, 5)
        : "";

    setMsg(editProjectTaskMessage, "", "");
    editProjectTaskModal.classList.add("show");
}

function closeEditProjectTask() {
    editProjectTaskModal.classList.remove("show");
    editProjectTaskForm.reset();
    setMsg(editProjectTaskMessage, "", "");
}

closeEditProjectTaskModal.addEventListener("click", closeEditProjectTask);
cancelEditProjectTaskButton.addEventListener("click", closeEditProjectTask);
editProjectTaskModal.addEventListener("click", function (event) {
    if (event.target === editProjectTaskModal) closeEditProjectTask();
});

editProjectTaskForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const taskId = document.getElementById("editProjectTaskId").value;
    const title = document.getElementById("editProjectTaskTitle").value.trim();
    const description = document.getElementById("editProjectTaskDescription").value.trim();
    const priority = document.getElementById("editProjectTaskPriority").value;
    const status = document.getElementById("editProjectTaskStatus").value;
    const dueDate = document.getElementById("editProjectTaskDueDate").value;
    const dueTime = document.getElementById("editProjectTaskDueTime").value;

    if (!title) {
        setMsg(editProjectTaskMessage, "Task title is required.", "error");
        return;
    }

    setMsg(editProjectTaskMessage, "Saving changes...", "");

    try {
        const result = await App.apiRequest("../api/tasks/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                id: taskId,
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
            setMsg(editProjectTaskMessage, result.data.message || "Failed to update task.", "error");
            return;
        }

        closeEditProjectTask();
        App.showToast("Task updated", "success");
        await loadProjectTasks();
    } catch (error) {
        setMsg(editProjectTaskMessage, error.message || "Unable to connect to server.", "error");
    }
});

async function deleteProjectTask(taskId) {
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
        await loadProjectTasks();
    } catch (error) {
        App.showToast("Unable to delete task.", "error");
    }
}

window.toggleProjectTask = toggleProjectTask;
window.editProjectTask = editProjectTask;
window.deleteProjectTask = deleteProjectTask;

loadProject();
loadProjectTasks();
