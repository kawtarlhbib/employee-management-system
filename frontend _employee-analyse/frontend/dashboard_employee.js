
import {BaseUrl} from "../config/config.js";
const user = JSON.parse(localStorage.getItem("user"));



document.getElementById("username").textContent = user ? user.name : "Employé";

if (user && user.id) {
   
fetch(`${BaseUrl}?url=attendance/get&user_id=${user.id}`)
        .then(res => res.json())
        .then(result => {
            if (result.status === 200 && result.data !== "empty") {
                renderAttendance(result.data);
                updateAttendanceCard(result.data);
            }
        })
        .catch(err => console.error("Attendance fetch error:", err));
}


function renderAttendance(records) {
    const container = document.querySelector("#attendance-box"); // the Recent Attendance box
    // Clear static items
    container.querySelectorAll(".attendance-item").forEach(el => el.remove());

    records.forEach(record => {
        const statusClass = record.status === "present" ? "present" : "pending";
        const item = document.createElement("div");
        item.className = "attendance-item";
        item.innerHTML = `
            <span>${record.date}</span>
            <span class="${statusClass}">${record.status}</span>
        `;
        container.appendChild(item);
    });
}

function updateAttendanceCard(records) {
    const total = records.length;
    const presentCount = records.filter(r => r.status === "present" || r.status === "late").length;
    const pct = total > 0 ? Math.round((presentCount / total) * 100) : 0;
    const card = document.querySelector(".card .value.green");
    if (card) card.textContent = pct + "%";
}
fetch(`${BaseUrl}?url=performance/month&user_id=${user.id}`)
    .then(res => res.json())
    .then(result => {

        if (result.status === 200) {

            const perf = result.data;

            document.getElementById("performanceScore").textContent =
                perf.score + "%";

            document.getElementById("attendanceRate").textContent =
                perf.attendance_rate + "%";

            document.getElementById("lateCount").textContent =
                perf.late_count;

            document.getElementById("absentCount").textContent =
                perf.absent_count;

            document.getElementById("tasksDone").textContent =
                perf.tasks_done + "/" + perf.tasks_total;

        }
    })
    .catch(err => console.error(err));
    // Fetch tasks
if (user && user.id) {
    fetch(`${BaseUrl}?url=task/get&user_id=${user.id}`)
        .then(res => res.json())
        .then(result => {
            if (result.status === 200 && result.data !== "empty") {
                renderTasks(result.data);
            } else {
                renderTasks([]);
            }
        })
        .catch(err => console.error("Tasks fetch error:", err));
}

function renderTasks(tasks) {
    const tbody = document.getElementById("tasks-body");
    if (!tbody) return;

    const now = new Date();
    const month = now.getMonth() + 1;
    const year = now.getFullYear();

    // Affiche TOUTES les tasks (pas de filtre par mois)
    if (tasks.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" class="empty-state">No tasks found.</td></tr>`;
        return;
    }

    tbody.innerHTML = "";
    tasks.forEach(task => {
        const deadline = new Date(task.deadline);
        const isLate = deadline < now && task.status !== "done";
        const pillClass = task.status === "done" ? "pill-done" 
                        : task.status === "in_progress" ? "pill-progress" 
                        : "pill-pending";
        const pillLabel = task.status === "done" ? "Done" 
                        : task.status === "in_progress" ? "In Progress" 
                        : "Pending";

        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${task.title}</td>
            <td><span class="${isLate ? "deadline-late" : "deadline-ok"}">${task.deadline}${isLate ? " ⚠" : ""}</span></td>
            <td><span class="${pillClass}">${pillLabel}</span></td>
        `;
        tbody.appendChild(tr);
    });

    // Update task count badge
    const badge = document.getElementById("task-count");
    if (badge) badge.textContent = `${tasks.length} tasks`;}