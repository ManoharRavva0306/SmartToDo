const App = window.SmartTodoApp;
App.requireAuth();

const calendarGrid = document.getElementById("calendarGrid");
const monthTitle = document.getElementById("monthTitle");
const calendarSubtitle = document.getElementById("calendarSubtitle");
const previousMonth = document.getElementById("previousMonth");
const nextMonth = document.getElementById("nextMonth");
const todayButton = document.getElementById("todayButton");
const selectedDateTitle = document.getElementById("selectedDateTitle");
const selectedDateCount = document.getElementById("selectedDateCount");
const selectedDateTasks = document.getElementById("selectedDateTasks");

const todayDate = new Date();
let currentMonth = todayDate.getMonth();
let currentYear = todayDate.getFullYear();
let selectedDateString = formatDate(todayDate);
let allTasks = [];

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    return year + "-" + month + "-" + day;
}

function parseDateString(dateStr) {
    const parts = dateStr.split("-");
    return new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
}

async function loadTasks() {
    try {
        const result = await App.apiRequest("../api/tasks/list.php", { method: "GET" });
        if (!result) return;

        if (!result.data.success) {
            App.showToast(result.data.message || "Unable to load tasks.", "error");
            return;
        }

        allTasks = result.data.tasks || result.data.data || [];
        renderCalendar();
        showSelectedDate(parseDateString(selectedDateString));
    } catch (error) {
        console.error("Calendar load error:", error);
        App.showToast("Unable to connect to server.", "error");
    }
}

function renderCalendar() {
    calendarGrid.innerHTML = "";

    const firstDay = new Date(currentYear, currentMonth, 1);
    const lastDay = new Date(currentYear, currentMonth + 1, 0);
    const firstWeekday = firstDay.getDay();
    const daysInMonth = lastDay.getDate();
    const prevMonthLastDay = new Date(currentYear, currentMonth, 0).getDate();

    monthTitle.textContent = new Date(currentYear, currentMonth).toLocaleDateString("en-US", {
        month: "long",
        year: "numeric"
    });

    const monthPrefix =
        currentYear + "-" + String(currentMonth + 1).padStart(2, "0") + "-";
    const monthCount = allTasks.filter(function (t) {
        return t.due_date && String(t.due_date).startsWith(monthPrefix);
    }).length;
    calendarSubtitle.textContent =
        monthCount === 1
            ? "1 task scheduled this month."
            : monthCount + " tasks scheduled this month.";

    for (let i = firstWeekday - 1; i >= 0; i--) {
        calendarGrid.appendChild(createDayCell(prevMonthLastDay - i, true, currentMonth - 1, currentYear));
    }

    for (let day = 1; day <= daysInMonth; day++) {
        calendarGrid.appendChild(createDayCell(day, false, currentMonth, currentYear));
    }

    const totalCells = calendarGrid.children.length;
    const remaining = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
    for (let day = 1; day <= remaining; day++) {
        calendarGrid.appendChild(createDayCell(day, true, currentMonth + 1, currentYear));
    }
}

function createDayCell(day, otherMonth, month, year) {
    const cell = document.createElement("div");
    cell.className = "calendar-day";
    if (otherMonth) cell.classList.add("other-month");

    const date = new Date(year, month, day);
    const dateString = formatDate(date);
    const todayString = formatDate(new Date());

    if (dateString === todayString) cell.classList.add("today");
    if (dateString === selectedDateString) cell.classList.add("selected");

    const dayTasks = allTasks.filter(function (task) {
        return task.due_date === dateString;
    });

    if (dayTasks.length > 0) cell.classList.add("has-tasks");

    const header = document.createElement("div");
    header.className = "day-header";

    const number = document.createElement("span");
    number.className = "day-number";
    number.textContent = day;
    header.appendChild(number);

    if (dateString === todayString) {
        const badge = document.createElement("span");
        badge.className = "today-dot";
        badge.textContent = "Today";
        header.appendChild(badge);
    }

    cell.appendChild(header);

    dayTasks.slice(0, 3).forEach(function (task) {
        const el = document.createElement("div");
        el.className =
            "day-task " +
            (task.priority || "medium") +
            (task.status === "completed" ? " completed" : "");
        el.textContent = task.title;
        el.title = task.title;
        cell.appendChild(el);
    });

    if (dayTasks.length > 3) {
        const more = document.createElement("div");
        more.className = "day-more";
        more.textContent = "+" + (dayTasks.length - 3) + " more";
        cell.appendChild(more);
    }

    cell.addEventListener("click", function () {
        selectedDateString = dateString;
        if (otherMonth) {
            currentMonth = date.getMonth();
            currentYear = date.getFullYear();
        }
        renderCalendar();
        showSelectedDate(date);
    });

    return cell;
}

function formatStatusLabel(status) {
    if (status === "in_progress") return "In Progress";
    if (status === "completed") return "Completed";
    return "To Do";
}

function showSelectedDate(date) {
    const dateString = formatDate(date);

    selectedDateTitle.textContent = date.toLocaleDateString("en-US", {
        weekday: "long",
        month: "long",
        day: "numeric",
        year: "numeric"
    });

    const tasks = allTasks.filter(function (task) {
        return task.due_date === dateString;
    });

    selectedDateCount.textContent =
        tasks.length === 1 ? "1 task scheduled" : tasks.length + " tasks scheduled";

    if (!tasks.length) {
        selectedDateTasks.innerHTML =
            '<div class="empty-state"><p>No tasks scheduled for this date.</p></div>';
        return;
    }

    selectedDateTasks.innerHTML = tasks.map(function (task) {
        const status = task.status || "todo";
        const priority = task.priority || "medium";
        const completed = status === "completed";

        return (
            '<div class="task-item' + (completed ? " completed" : "") + '">' +
                '<button type="button" class="task-check-btn' + (completed ? " completed" : "") + '" ' +
                    'onclick="toggleCalendarTask(' + Number(task.id) + ', \'' + App.escapeHTML(status) + '\')" ' +
                    'title="' + (completed ? "Mark as to do" : "Complete task") + '">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>' +
                "</button>" +
                '<div class="task-content">' +
                    '<div class="task-title">' + App.escapeHTML(task.title) + "</div>" +
                    (task.description ? '<p class="task-description">' + App.escapeHTML(task.description) + "</p>" : "") +
                    '<div class="task-meta">' +
                        '<span class="badge priority-' + App.escapeHTML(priority) + '">' + App.escapeHTML(priority.charAt(0).toUpperCase() + priority.slice(1)) + "</span>" +
                        '<span class="badge status-' + App.escapeHTML(status) + '">' + App.escapeHTML(formatStatusLabel(status)) + "</span>" +
                        (task.due_time ? '<span class="due-pill">' + App.escapeHTML(App.formatTime(task.due_time)) + "</span>" : "") +
                    "</div>" +
                "</div>" +
            "</div>"
        );
    }).join("");
}

async function toggleCalendarTask(taskId, currentStatus) {
    const newStatus = currentStatus === "completed" ? "todo" : "completed";
    try {
        const result = await App.apiRequest("../api/tasks/update.php", {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: taskId, status: newStatus })
        });
        if (!result || !result.data.success) return;

        App.showToast(newStatus === "completed" ? "Task completed" : "Task reopened", "success");
        await loadTasks();
    } catch (error) {
        App.showToast("Unable to update task.", "error");
    }
}

previousMonth.addEventListener("click", function () {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    renderCalendar();
});

nextMonth.addEventListener("click", function () {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    renderCalendar();
});

todayButton.addEventListener("click", function () {
    const today = new Date();
    currentMonth = today.getMonth();
    currentYear = today.getFullYear();
    selectedDateString = formatDate(today);
    renderCalendar();
    showSelectedDate(today);
});

window.toggleCalendarTask = toggleCalendarTask;

loadTasks();
