import {BaseUrl} from "../config/config.js";
import employeeApi from "../API/employee.api.js";

// ─── Section switching ─────────────────────────────────────────────────────
window.showSection = function(name) {
    document.getElementById("section-employees").classList.toggle("section-hidden", name !== "employees");

    const dashItems = ["totalEmployees","avgAttendance","avgPerformance","highRiskCount"]
        .map(id => document.getElementById(id)?.closest(".cards"))
        .filter(Boolean);
    const boxes = document.querySelectorAll(".main > .box, .main > .cards, .main > .topbar:first-of-type");

    // Show/hide main dashboard content
    document.querySelector(".topbar").style.display = name === "dashboard" ? "" : "none";
    document.querySelector(".cards")?.style && (document.querySelector(".cards").style.display = name === "dashboard" ? "" : "none");
    document.querySelectorAll(".main > .box").forEach(b => {
        if (!b.closest("#section-employees")) b.style.display = name === "dashboard" ? "" : "none";
    });

    document.querySelectorAll(".menu li").forEach(li => li.classList.remove("active"));
    document.getElementById(`menu-${name}`)?.classList.add("active");

    if (name === "employees") loadEmpMgmt();
};

// ─── 1. Auth check ──────────────────────────────────────────────────────────
const user = JSON.parse(localStorage.getItem("user"));
if (!user || !user.id || user.role?.toLowerCase() !== "responsable") {
    alert("Access denied or session expired.");
    window.location.href = "login.html";
}

// ─── 2. Set manager identity ───────────────────────────────────────────────
const firstName = (user.name || "Manager").split(" ")[0];
document.getElementById("username").textContent = user.name || "Manager";
document.getElementById("usernameTop").textContent = firstName;

const avatarUrl = `url('https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(user.name || user.id)}')`;
document.getElementById("userAvatar").style.backgroundImage = avatarUrl;
document.getElementById("profileAvatar").style.backgroundImage = avatarUrl;

// ─── 3. Load all employees + their data ───────────────────────────────────
let allEmployees = [];

async function loadDashboard() {
    try {
        const searchEl = document.getElementById("searchInput");
        if (searchEl) searchEl.value = ""; // prevent stale/autofilled value from filtering out all rows

        const employees = await employeeApi.getAll();

        if (!employees || employees.length === 0) {
            document.getElementById("employeeTable").innerHTML =
                `<tr><td colspan="6" class="empty-row">No employees found.</td></tr>`;
            return;
        }

        const enriched = await Promise.all(employees.map(async (emp) => {
            const [tasks, attendance, perf] = await Promise.allSettled([
                employeeApi.getTasksByEmployee(emp.id),
                employeeApi.getAttendanceByEmployee(emp.id),
                employeeApi.getPerformanceByEmployee(emp.id)
            ]);

            const taskData  = tasks.status      === "fulfilled" ? tasks.value      : [];
            const attData   = attendance.status === "fulfilled" ? attendance.value : [];
            const perfData  = perf.status       === "fulfilled" ? perf.value       : {};

            const doneTasks   = Array.isArray(taskData) ? taskData.filter(t => t.status?.toLowerCase() === "done").length : 0;
            const presentDays = Array.isArray(attData)  ? attData.filter(a => ["present","late"].includes(a.status?.toLowerCase())).length : 0;
            const totalTasks  = Array.isArray(taskData) ? taskData.length : 0;
            const totalDays   = Array.isArray(attData)  ? attData.length : 0;
            const attPct      = totalDays > 0 ? Math.round((presentDays / totalDays) * 100) : null;
            const score       = perfData?.score !== undefined && perfData?.score !== null ? parseInt(perfData.score) : null;

            let risk = "—";
            if (score !== null) {
                risk = score >= 80 ? "Low" : score >= 60 ? "Medium" : "High";
            }

            return { ...emp, taskData, attData, doneTasks, totalTasks, attPct, score, risk };
        }));

        allEmployees = enriched;

        // Summary cards
        document.getElementById("totalEmployees").textContent = enriched.length;

        const withAtt = enriched.filter(e => e.attPct !== null);
        document.getElementById("avgAttendance").textContent = withAtt.length > 0
            ? `${Math.round(withAtt.reduce((s, e) => s + e.attPct, 0) / withAtt.length)}%` : "—";

        const withPerf = enriched.filter(e => e.score !== null);
        document.getElementById("avgPerformance").textContent = withPerf.length > 0
            ? `${Math.round(withPerf.reduce((s, e) => s + parseInt(e.score), 0) / withPerf.length)}%` : "—";

        document.getElementById("highRiskCount").textContent = enriched.filter(e => e.risk === "High").length;

        // Present / Absent today — based on whether each employee has a
        // check-in record for today's date (no explicit "absent" status is
        // ever written by the backend, so "absent" = no record today).
        const todayStr = new Date().toISOString().slice(0, 10); // "YYYY-MM-DD"
        const presentToday = enriched.filter(e =>
            Array.isArray(e.attData) &&
            e.attData.some(a => a.date === todayStr && ["present", "late"].includes(a.status?.toLowerCase()))
        ).length;
        const absentToday = enriched.length - presentToday;

        document.getElementById("presentToday").textContent = presentToday;
        document.getElementById("absentToday").textContent = absentToday;

        renderTable(enriched);

    } catch (err) {
        console.error("Dashboard error:", err);
        document.getElementById("employeeTable").innerHTML =
            `<tr><td colspan="6" class="error-row">Failed to load employee data.</td></tr>`;
    }
}

// ─── 4. Render employee rows ───────────────────────────────────────────────
function renderTable(employees) {
    const tbody = document.getElementById("employeeTable");
    if (employees.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="empty-row">No results found.</td></tr>`;
        return;
    }

    tbody.innerHTML = employees.map(emp => {
        const riskClass = { Low: "risk-low", Medium: "risk-medium", High: "risk-high" }[emp.risk] || "";
        const avatarSrc = `https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(emp.name || emp.id)}`;

        return `
        <tr>
          <td>
            <img class="employee-avatar" src="${avatarSrc}" alt="">
            ${emp.name || "—"}
          </td>
          <td>${emp.attPct !== null ? emp.attPct + "%" : "—"}</td>
          <td>${emp.doneTasks} / ${emp.totalTasks}</td>
          <td>${emp.score !== null ? emp.score + "%" : "—"}</td>
          <td><span class="status ${riskClass}">${emp.risk}</span></td>
          <td><button class="btn-view" onclick="openModal(${emp.id})">View</button></td>
        </tr>`;
    }).join("");
}

// ─── 5. Search / filter ─────────────────────────────────────────────────────
window.filterTable = function() {
    const q = document.getElementById("searchInput").value.toLowerCase();
    renderTable(allEmployees.filter(e => (e.name || "").toLowerCase().includes(q)));
};

// ─── 6. Load leave requests for ONE employee (FIX) ─────────────────────────
async function loadLeaveForEmployee(userId) {
    try {
        const res = await fetch(`${BaseUrl}?url=leave/getByEmployee&user_id=${userId}`);
        const data = await res.json();
        const tbody = document.getElementById("leaveTable");

        if (!data.data || data.data === "empty" || data.data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; padding:20px; color:#8892a4;">No leave requests.</td></tr>`;
            return;
        }

        tbody.innerHTML = data.data.map(l => {
            const badgeColor = { pending: "#f59e0b", approved: "#16a34a", rejected: "#ef4444" }[l.status] || "#8892a4";
            const isPending = l.status === "pending";
            return `
            <tr style="border-bottom:1px solid #f0f2f8; font-size:14px;">
              <td style="padding:12px;">${l.start_date}</td>
              <td style="padding:12px;">${l.end_date}</td>
              <td style="padding:12px;">
                <span style="background:${badgeColor}22; color:${badgeColor}; padding:4px 12px; border-radius:20px; font-weight:600; font-size:12px;">
                  ${l.status.charAt(0).toUpperCase() + l.status.slice(1)}
                </span>
              </td>
              <td style="padding:12px; display:flex; gap:8px;">
                ${isPending ? `
                  <button onclick="updateLeave(${l.id}, 'approved')"
                    style="background:#16a34a; color:white; border:none; padding:6px 14px; border-radius:8px; cursor:pointer; font-weight:600; font-size:13px;">
                    ✓ Approve
                  </button>
                  <button onclick="updateLeave(${l.id}, 'rejected')"
                    style="background:#ef4444; color:white; border:none; padding:6px 14px; border-radius:8px; cursor:pointer; font-weight:600; font-size:13px;">
                    ✗ Reject
                  </button>
                ` : "—"}
              </td>
            </tr>`;
        }).join("");

    } catch (err) {
        console.error("Leave load error:", err);
    }
}

// ─── 7. Detail modal ───────────────────────────────────────────────────────
window.openModal = async function(empId) {
    const emp = allEmployees.find(e => e.id == empId);
    if (!emp) return;

    document.getElementById("modalName").textContent = emp.name || "Employee";
    document.getElementById("modalAttendance").textContent = emp.attPct !== null ? `${emp.attPct}%` : "—";
    document.getElementById("modalTasks").textContent = `${emp.doneTasks}/${emp.totalTasks}`;
    document.getElementById("modalPerf").textContent = emp.score !== null ? `${emp.score}%` : "—";
console.log(emp.taskData);
    // Tasks table
    const tasksTbody = document.getElementById("modalTasks-table");
    if (!emp.taskData || emp.taskData.length === 0) {
        tasksTbody.innerHTML = `<tr><td colspan="3" class="empty-row">No tasks.</td></tr>`;
    } else {
        tasksTbody.innerHTML = emp.taskData.slice(0, 5).map(t => {
           const cls = { "done":"risk-low", "in_progress":"risk-medium", "pending":"risk-high" }[t.status?.toLowerCase()] || "";
           return `<tr><td>${t.title || "Task #"+t.id}</td><td><span class="status ${cls}">${t.status}</span></td><td>${t.deadline||"—"}</td></tr>`;
        }).join("");
    }

    // Attendance list
    const attList = document.getElementById("modalAttendance-list");
    if (!emp.attData || emp.attData.length === 0) {
        attList.innerHTML = `<p class="empty-row">No attendance records.</p>`;
    } else {
        attList.innerHTML = emp.attData.slice(-5).reverse().map(r => {
            const present = r.status?.toLowerCase() === "present";
            return `<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f0f2f8;font-size:14px;">
              <span>${r.date}</span>
              <span style="font-weight:600;color:${present ? "var(--green)" : "var(--red)"}">${r.status}</span>
            </div>`;
        }).join("");
    }

    // ✅ Load only THIS employee's leave requests
    await loadLeaveForEmployee(emp.id);

    document.getElementById("modal").classList.add("open");
};

window.closeModal = function() {
    document.getElementById("modal").classList.remove("open");
};

document.getElementById("modal").addEventListener("click", (e) => {
    if (e.target === document.getElementById("modal")) closeModal();
});

// ─── 8. Update leave status ────────────────────────────────────────────────
window.updateLeave = async function(id, status) {
    try {
        const res = await fetch(`${BaseUrl}?url=leave/update&id=${id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ status })
        });
        const data = await res.json();
        if (data.status === 200) {
            // Refresh the leave table for the currently open employee
            const modalName = document.getElementById("modalName").textContent;
            const emp = allEmployees.find(e => e.name === modalName);
            if (emp) loadLeaveForEmployee(emp.id);
        }
    } catch (err) {
        console.error("Update leave error:", err);
    }
};

// ─── 9. Logout ─────────────────────────────────────────────────────────────
document.getElementById("logoutBtn").addEventListener("click", () => {
    localStorage.removeItem("user");
    window.location.href = "login.html";
});

// ─── 10. Init ──────────────────────────────────────────────────────────────
// ─── 10. Init ──────────────────────────────────────────────
loadDashboard();
loadNotifications();

// Refresh notifications every 5 seconds
setInterval(loadNotifications, 5000);

// ─── 11. Employee Management ───────────────────────────────────────────────
let allEmpList = [];
let deleteTargetId = null;

async function loadEmpMgmt() {
    const tbody = document.getElementById("empMgmtTable");
    tbody.innerHTML = `<tr><td colspan="4" class="loading-row">Loading…</td></tr>`;
    try {
        const res  = await fetch(`${BaseUrl}?url=users/getAll`);
        const data = await res.json();
        allEmpList = (data.status === 200 && data.data !== "empty") ? data.data : [];
        renderEmpTable(allEmpList);
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="4" class="error-row">Failed to load employees.</td></tr>`;
    }
}

function renderEmpTable(list) {
    const tbody = document.getElementById("empMgmtTable");
    if (!list.length) {
        tbody.innerHTML = `<tr><td colspan="4" class="empty-row">No employees found.</td></tr>`;
        return;
    }
    tbody.innerHTML = list.map(emp => {
        const avatar = `https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(emp.name || emp.id)}`;
        const roleBadge = emp.role === "responsable"
            ? `<span style="background:#eff6ff;color:#2453ff;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Responsable</span>`
            : `<span style="background:#f0fdf4;color:#16a34a;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Employee</span>`;
        return `
        <tr>
          <td>
            <img src="${avatar}" alt="" style="width:30px;height:30px;border-radius:50%;vertical-align:middle;margin-right:8px;">
            ${emp.name || "—"}
          </td>
          <td style="color:var(--muted)">${emp.email || "—"}</td>
          <td>${roleBadge}</td>
          <td>
            <button class="btn-edit" onclick="openEditForm(${emp.id})">✏️ Edit</button>
            <button class="btn-del"  onclick="askDelete(${emp.id}, '${(emp.name||"").replace(/'/g,"\\'")}')">🗑️ Delete</button>
          </td>
        </tr>`;
    }).join("");
}

window.filterEmpTable = function() {
    const q = document.getElementById("empSearchInput").value.toLowerCase();
    renderEmpTable(allEmpList.filter(e => (e.name||"").toLowerCase().includes(q) || (e.email||"").toLowerCase().includes(q)));
};

// ── Add form ──
window.openAddForm = function() {
    document.getElementById("formTitle").textContent    = "Add Employee";
    document.getElementById("formEmpId").value          = "";
    document.getElementById("formName").value           = "";
    document.getElementById("formEmail").value          = "";
    document.getElementById("formPassword").value       = "";
    document.getElementById("formRole").value           = "employee";
    document.getElementById("formPasswordGroup").style.display = "";
    document.getElementById("formOverlay").classList.add("open");
};

// ── Edit form ──
window.openEditForm = function(id) {
    const emp = allEmpList.find(e => e.id == id);
    if (!emp) return;
    document.getElementById("formTitle").textContent    = "Edit Employee";
    document.getElementById("formEmpId").value          = emp.id;
    document.getElementById("formName").value           = emp.name  || "";
    document.getElementById("formEmail").value          = emp.email || "";
    document.getElementById("formPassword").value       = "";
    document.getElementById("formRole").value           = emp.role  || "employee";
    document.getElementById("formPasswordGroup").style.display = ""; // keep visible for password reset
    document.getElementById("formOverlay").classList.add("open");
};

window.closeFormModal = function() {
    document.getElementById("formOverlay").classList.remove("open");
};

// ── Submit (create or update) ──
window.submitForm = async function() {
    const id       = document.getElementById("formEmpId").value;
    const name     = document.getElementById("formName").value.trim();
    const email    = document.getElementById("formEmail").value.trim();
    const password = document.getElementById("formPassword").value.trim();
    const role     = document.getElementById("formRole").value;

    if (!name || !email) { showToast("⚠️ Name and email are required.", true); return; }

    try {
        if (!id) {
            // CREATE
            if (!password) { showToast("⚠️ Password is required for new employees.", true); return; }
            const res  = await fetch(`${BaseUrl}?url=users/create`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ name, email, password, role })
            });
            const data = await res.json();
            if (data.status === 201) { showToast("✅ Employee created!"); closeFormModal(); loadEmpMgmt(); }
            else showToast("❌ Failed to create employee.", true);
        } else {
            // UPDATE
            const body = { name, email, password: password || "UNCHANGED_KEEP", role };
            const res  = await fetch(`${BaseUrl}?url=users/update&id=${id}`, {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(body)
            });
            const data = await res.json();
            if (data.status === 200) { showToast("✅ Employee updated!"); closeFormModal(); loadEmpMgmt(); }
            else showToast("❌ Failed to update employee.", true);
        }
    } catch (err) {
        showToast("❌ Network error.", true);
    }
};

// ── Delete ──
window.askDelete = function(id, name) {
    deleteTargetId = id;
    document.getElementById("confirmText").textContent = `Are you sure you want to delete "${name}"? This cannot be undone.`;
    document.getElementById("confirmOverlay").classList.add("open");
};

window.closeConfirm = function() {
    document.getElementById("confirmOverlay").classList.remove("open");
    deleteTargetId = null;
};

window.confirmDelete = async function() {
    if (!deleteTargetId) return;
    try {
        const res  = await fetch(`${BaseUrl}?url=users/delete&id=${deleteTargetId}`, { method: "DELETE" });
        const data = await res.json();
        if (data.status === 200) { showToast("🗑️ Employee deleted."); closeConfirm(); loadEmpMgmt(); }
        else showToast("❌ Failed to delete.", true);
    } catch {
        showToast("❌ Network error.", true);
    }
};

// ── Toast ──
function showToast(msg, isError = false) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.style.background = isError ? "#ef4444" : "#0b1742";
    t.classList.add("show");
    setTimeout(() => t.classList.remove("show"), 3000);
}
async function loadNotifications() {

    const res = await fetch(`${BaseUrl}?url=leave/pending`);
    const data = await res.json();

    const notification = document.getElementById("leaveNotification");

    notification.innerHTML = "";

    if(data.data == "empty") return;

    if (data.data.length > 0) {
    const item = data.data[0];

    notification.innerHTML = `
        <div style="
            background:#fff3cd;
            padding:12px;
            border-left:4px solid orange;
            border-radius:8px;
            margin-bottom:15px;
        ">
            🔔 <strong>${item.name}</strong> requested a leave.
        </div>
    `;
}

}

// ── Second logout button ──
document.getElementById("logoutBtn2")?.addEventListener("click", () => {
    localStorage.removeItem("user");
    window.location.href = "login.html";
});