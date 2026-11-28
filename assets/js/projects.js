const App = window.SmartTodoApp;
App.requireAuth();

let currentProjects = [];
let taskStatsByProject = {};

const projectsGrid = document.getElementById("projectsGrid");
const projectsSubtitle = document.getElementById("projectsSubtitle");
const projectSearch = document.getElementById("projectSearch");

const projectModal = document.getElementById("projectModal");
const addProjectButton = document.getElementById("addProjectButton");
const closeProjectModal = document.getElementById("closeProjectModal");
const cancelProjectButton = document.getElementById("cancelProjectButton");
const projectForm = document.getElementById("projectForm");
const projectModalTitle = document.getElementById("projectModalTitle");
const projectIdInput = document.getElementById("projectId");
const projectNameInput = document.getElementById("projectName");
const projectDescriptionInput = document.getElementById("projectDescription");
const projectMessage = document.getElementById("projectMessage");

function setMsg(text, type) {
    projectMessage.textContent = text;
    projectMessage.className = "form-message" + (type ? " " + type : "");
}

function buildTaskStats(tasks) {
    taskStatsByProject = {};
    (tasks || []).forEach(function (task) {
        if (!task.project_id) return;
        const key = String(task.project_id);
        if (!taskStatsByProject[key]) {
            taskStatsByProject[key] = { total: 0, completed: 0 };
        }
        taskStatsByProject[key].total += 1;
        if (task.status === "completed") {
            taskStatsByProject[key].completed += 1;
        }
    });
}

async function loadProjects() {
    try {
        const [projRes, taskRes] = await Promise.all([
            App.apiRequest("../api/projects/list.php", { method: "GET" }),
            App.apiRequest("../api/tasks/list.php", { method: "GET" })
        ]);
        if (!projRes) return;

        if (!projRes.data.success) {
            projectsGrid.innerHTML =
                '<div class="empty-state"><h3>Unable to load projects</h3><p>' +
                App.escapeHTML(projRes.data.message || "Please try again.") +
                "</p></div>";
            return;
        }

        if (taskRes && taskRes.data.success) {
            buildTaskStats(taskRes.data.tasks || taskRes.data.data || []);
        }

        currentProjects = projRes.data.projects || projRes.data.data || [];
        projectsSubtitle.textContent =
            currentProjects.length === 1
                ? "1 active project in your workspace."
                : currentProjects.length + " projects in your workspace.";

        renderProjects();
    } catch (error) {
        console.error("Load projects error:", error);
        projectsGrid.innerHTML =
            '<div class="empty-state"><h3>Unable to connect</h3><p>Please check your connection and try again.</p></div>';
    }
}

function renderProjects() {
    const query = (projectSearch.value || "").trim().toLowerCase();
    const list = currentProjects.filter(function (p) {
        if (!query) return true;
        return (
            (p.name || "").toLowerCase().includes(query) ||
            (p.description || "").toLowerCase().includes(query)
        );
    });

    if (!list.length) {
        projectsGrid.innerHTML =
            '<div class="empty-state">' +
            '<div class="empty-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg></div>' +
            "<h3>" + (query ? "No matching projects" : "No projects yet") + "</h3>" +
            "<p>" + (query ? "Try a different search term." : "Create your first project to organize related tasks.") + "</p>" +
            "</div>";
        return;
    }

    projectsGrid.innerHTML = list.map(function (project) {
        const stats = taskStatsByProject[String(project.id)] || {
            total: project.task_count ?? 0,
            completed: 0
        };
        const pct = stats.total > 0 ? Math.round((stats.completed / stats.total) * 100) : 0;
        const detailsUrl = "project-details.php?id=" + encodeURIComponent(project.id);

        return (
            '<article class="project-card">' +
                '<div class="project-top">' +
                    '<a href="' + detailsUrl + '" class="project-icon" title="Open project">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>' +
                    "</a>" +
                    '<div class="project-actions">' +
                        '<button type="button" class="task-action-btn" onclick="editProject(' + Number(project.id) + ')" title="Edit project">' +
                            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>' +
                        "</button>" +
                        '<button type="button" class="task-action-btn delete" onclick="deleteProject(' + Number(project.id) + ')" title="Delete project">' +
                            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>' +
                        "</button>" +
                    "</div>" +
                "</div>" +
                '<h3 class="project-name"><a href="' + detailsUrl + '">' + App.escapeHTML(project.name || "Untitled Project") + "</a></h3>" +
                '<p class="project-description">' + App.escapeHTML(project.description || "No description provided.") + "</p>" +
                '<div class="project-progress">' +
                    '<div class="project-progress-label">' +
                        "<span>Progress</span>" +
                        "<span>" + stats.completed + "/" + stats.total + " tasks (" + pct + "%)</span>" +
                    "</div>" +
                    '<div class="progress-track"><div class="progress-fill" style="width:' + pct + '%;"></div></div>' +
                "</div>" +
                '<div class="project-footer">' +
                    '<span class="project-task-count">' + stats.total + (stats.total === 1 ? " task" : " tasks") + "</span>" +
                    '<a href="' + detailsUrl + '" class="project-open">Open Project →</a>' +
                "</div>" +
            "</article>"
        );
    }).join("");
}

function openCreateModal() {
    projectModalTitle.textContent = "New Project";
    projectIdInput.value = "";
    projectNameInput.value = "";
    projectDescriptionInput.value = "";
    setMsg("", "");
    projectModal.classList.add("show");
    projectNameInput.focus();
}

function closeModal() {
    projectModal.classList.remove("show");
    projectForm.reset();
    projectIdInput.value = "";
    setMsg("", "");
}

addProjectButton.addEventListener("click", openCreateModal);
closeProjectModal.addEventListener("click", closeModal);
cancelProjectButton.addEventListener("click", closeModal);
projectModal.addEventListener("click", function (event) {
    if (event.target === projectModal) closeModal();
});
projectSearch.addEventListener("input", renderProjects);

projectForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const id = projectIdInput.value.trim();
    const name = projectNameInput.value.trim();
    const description = projectDescriptionInput.value.trim();

    if (!name) {
        setMsg("Project name is required.", "error");
        return;
    }

    setMsg(id ? "Updating project..." : "Creating project...", "");

    try {
        const url = id ? "../api/projects/update.php" : "../api/projects/create.php";
        const method = id ? "PATCH" : "POST";
        const body = id
            ? { id: id, name: name, description: description || null }
            : { name: name, description: description || null };

        const result = await App.apiRequest(url, {
            method: method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(body)
        });
        if (!result) return;

        if (!result.data.success) {
            setMsg(result.data.message || "Failed to save project.", "error");
            return;
        }

        closeModal();
        App.showToast(id ? "Project updated" : "Project created", "success");
        await loadProjects();
    } catch (error) {
        setMsg(error.message || "Unable to connect to server.", "error");
    }
});

function editProject(id) {
    const project = currentProjects.find(function (item) {
        return String(item.id) === String(id);
    });
    if (!project) return;

    projectModalTitle.textContent = "Edit Project";
    projectIdInput.value = project.id;
    projectNameInput.value = project.name || "";
    projectDescriptionInput.value = project.description || "";
    setMsg("", "");
    projectModal.classList.add("show");
}

async function deleteProject(id) {
    if (!confirm("Are you sure you want to delete this project?")) return;

    try {
        const result = await App.apiRequest("../api/projects/delete.php", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });
        if (!result) return;

        if (!result.data.success) {
            App.showToast(result.data.message || "Failed to delete project.", "error");
            return;
        }

        App.showToast("Project deleted", "success");
        await loadProjects();
    } catch (error) {
        App.showToast("Unable to delete project.", "error");
    }
}

window.editProject = editProject;
window.deleteProject = deleteProject;

loadProjects();
