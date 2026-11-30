
"use strict";

// ============================================
// KONFIGURASI API
// ============================================

const API_URL = "/api/tasks";

// ============================================
// MENGAMBIL ELEMEN HTML
// ============================================

const elements = {
    statTotal: document.getElementById("statTotal"),
    statTodo: document.getElementById("statTodo"),
    statProgress: document.getElementById("statProgress"),
    statCompleted: document.getElementById("statCompleted"),

    completionRate: document.getElementById("completionRate"),
    completionBar: document.getElementById("completionBar"),

    taskList: document.getElementById("taskList"),
    taskTable: document.querySelector(".table-wrapper table"),
    emptyState: document.getElementById("emptyState"),

    searchInput: document.getElementById("searchInput"),
    statusFilter: document.getElementById("statusFilter"),

    taskModal: document.getElementById("taskModal"),
    taskForm: document.getElementById("taskForm"),
    taskId: document.getElementById("taskId"),

    modalTitle: document.getElementById("modalTitle"),
    titleInput: document.getElementById("titleInput"),
    descriptionInput: document.getElementById("descriptionInput"),
    priorityInput: document.getElementById("priorityInput"),
    statusInput: document.getElementById("statusInput"),
    dueDateInput: document.getElementById("dueDateInput"),

    formError: document.getElementById("formError"),
    submitTaskButton: document.getElementById("submitTaskButton"),

    toastContainer: document.getElementById("toastContainer")
};

// ============================================
// DATA SEMENTARA DI FRONTEND
// ============================================

let tasks = [];
let isSubmitting = false;

// ============================================
// FUNGSI KOMUNIKASI REST API
// ============================================

async function apiRequest(url, options = {}) {

    let response;

    try {

        response = await fetch(url, {
            ...options,

            headers: {
                Accept: "application/json",

                ...(options.body
                    ? { "Content-Type": "application/json" }
                    : {}),

                ...(options.headers || {})
            }
        });

    } catch (error) {

        throw new Error(
            "Tidak dapat terhubung ke server. Periksa koneksi atau server PHP."
        );
    }

    const responseText = await response.text();

    let result;

    try {

        result = JSON.parse(responseText);

    } catch (error) {

        throw new Error(
            "Server mengirimkan respons yang tidak valid."
        );
    }

    if (!response.ok || result.success !== true) {

        throw new Error(
            result.message || "Terjadi kesalahan pada aplikasi."
        );
    }

    return result;
}

// ============================================
// FUNGSI NOTIFIKASI
// ============================================

function showToast(message, type = "success") {

    const toast = document.createElement("div");

    toast.className = type === "error"
        ? "toast error"
        : "toast";

    // textContent mencegah pesan diperlakukan sebagai HTML
    toast.textContent = message;

    elements.toastContainer.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3500);
}

// ============================================
// FUNGSI ESCAPE HTML
// ============================================

function escapeHTML(value) {

    return String(value ?? "").replace(
        /[&<>"']/g,
        character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[character]
    );
}

// ============================================
// MEMUAT DATA TUGAS DARI API
// ============================================

async function loadTasks() {

    elements.taskList.innerHTML = `
        <tr>
            <td colspan="6" class="loading-cell">
                Memuat data tugas...
            </td>
        </tr>
    `;

    try {

        const result = await apiRequest(API_URL, {
            method: "GET"
        });

        tasks = result.data.tasks || [];

        renderStatistics();
        renderTasks();

    } catch (error) {

        tasks = [];

        renderStatistics();

        elements.taskList.innerHTML = "";
        elements.taskTable.hidden = true;
        elements.emptyState.hidden = false;

        elements.emptyState.querySelector("h3").textContent =
            "Gagal Memuat Data";

        elements.emptyState.querySelector("p").textContent =
            error.message;

        elements.emptyState.querySelector("#emptyAddBtn").hidden = true;

        showToast(error.message, "error");
    }
}

// ============================================
// MENGHITUNG STATISTIK TUGAS
// ============================================

function renderStatistics() {

    const total = tasks.length;

    let todo = 0;
    let inProgress = 0;
    let completed = 0;

    for (const task of tasks) {

        switch (task.status) {

            case "To Do":
                todo++;
                break;

            case "Proses":
                inProgress++;
                break;

            case "Selesai":
                completed++;
                break;

        }
    }

    const percentage = total > 0
        ? Math.round((completed / total) * 100)
        : 0;

    elements.statTotal.textContent = total;
    elements.statTodo.textContent = todo;
    elements.statProgress.textContent = inProgress;
    elements.statCompleted.textContent = completed;

    elements.completionRate.textContent = percentage + "%";

    elements.completionBar.style.width = percentage + "%";

    elements.completionBar.setAttribute(
        "aria-valuenow",
        percentage
    );
}

// ============================================
// FORMAT TANGGAL
// ============================================

function formatDate(date) {

    if (!date) {
        return "-";
    }

    const dateObject = new Date(date + "T00:00:00");

    if (Number.isNaN(dateObject.getTime())) {
        return "-";
    }

    return dateObject.toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric"
    });
}

// ============================================
// MENAMPILKAN BADGE PRIORITAS
// ============================================

function getPriorityBadge(priority) {

    const classes = {
        "Tinggi": "priority-high",
        "Sedang": "priority-medium",
        "Rendah": "priority-low"
    };

    const className = classes[priority] || "priority-low";

    return `
        <span class="priority-badge ${className}">
            ${escapeHTML(priority)}
        </span>
    `;
}

// ============================================
// MENAMPILKAN BADGE STATUS
// ============================================

function getStatusBadge(status) {

    const classes = {
        "To Do": "status-todo",
        "Proses": "status-progress",
        "Selesai": "status-completed"
    };

    const className = classes[status] || "status-todo";

    return `
        <span class="status-badge ${className}">
            ${escapeHTML(status)}
        </span>
    `;
}

// ============================================
// MENAMPILKAN TABEL TUGAS
// ============================================

function renderTasks() {

    const keyword = elements.searchInput.value
        .trim()
        .toLowerCase();

    const selectedStatus = elements.statusFilter.value;

    // Filter berdasarkan nama dan deskripsi
    const filteredTasks = tasks.filter(task => {

        const matchesSearch =
            String(task.title).toLowerCase().includes(keyword) ||
            String(task.description || "").toLowerCase().includes(keyword);

        const matchesStatus =
            selectedStatus === "Semua" ||
            task.status === selectedStatus;

        return matchesSearch && matchesStatus;
    });

    // Menampilkan kondisi data kosong
    if (filteredTasks.length === 0) {

        elements.taskList.innerHTML = "";

        elements.taskTable.hidden = true;
        elements.emptyState.hidden = false;

        const heading = elements.emptyState.querySelector("h3");
        const description = elements.emptyState.querySelector("p");
        const addButton = elements.emptyState.querySelector("#emptyAddBtn");

        if (tasks.length === 0) {

            heading.textContent = "Belum Ada Tugas";

            description.textContent =
                "Tambahkan tugas pertama Anda untuk memulai.";

            addButton.hidden = false;

        } else {

            heading.textContent = "Tugas Tidak Ditemukan";

            description.textContent =
                "Tidak ada tugas yang sesuai dengan pencarian atau filter.";

            addButton.hidden = true;
        }

        return;
    }

    elements.taskTable.hidden = false;
    elements.emptyState.hidden = true;

    // Membuat baris tabel
    elements.taskList.innerHTML = filteredTasks.map((task, index) => {

        const id = Number(task.id);

        return `
            <tr>

                <td>${index + 1}</td>

                <td>
                    <strong>${escapeHTML(task.title)}</strong>

                    <div style="color:#94a3b8;font-size:11px;margin-top:3px;">
                        ${escapeHTML(task.description || "-")}
                    </div>
                </td>

                <td>
                    ${getPriorityBadge(task.priority)}
                </td>

                <td>
                    ${escapeHTML(formatDate(task.dueDate))}
                </td>

                <td>
                    ${getStatusBadge(task.status)}
                </td>

                <td>
                    <div class="task-actions">

                        <button
                            type="button"
                            class="action-btn btn-edit"
                            data-action="edit"
                            data-id="${id}"
                            title="Edit tugas"
                            aria-label="Edit tugas"
                        >
                            ✎
                        </button>

                        <button
                            type="button"
                            class="action-btn btn-delete"
                            data-action="delete"
                            data-id="${id}"
                            title="Hapus tugas"
                            aria-label="Hapus tugas"
                        >
                            ×
                        </button>

                    </div>
                </td>

            </tr>
        `;

    }).join("");
}

// ============================================
// MEMBUKA MODAL
// ============================================

function openModal(task = null) {

    elements.taskForm.reset();

    elements.formError.hidden = true;
    elements.formError.textContent = "";

    if (task) {

        elements.modalTitle.textContent = "Edit Tugas";

        elements.submitTaskButton.textContent = "Perbarui Tugas";

        elements.taskId.value = task.id;

        elements.titleInput.value = task.title;
        elements.descriptionInput.value = task.description || "";
        elements.priorityInput.value = task.priority;
        elements.statusInput.value = task.status;
        elements.dueDateInput.value = task.dueDate || "";

    } else {

        elements.modalTitle.textContent = "Tambah Tugas";

        elements.submitTaskButton.textContent = "Simpan Tugas";

        elements.taskId.value = "";

        elements.priorityInput.value = "Sedang";
        elements.statusInput.value = "To Do";
    }

    elements.taskModal.hidden = false;

    elements.titleInput.focus();
}

// ============================================
// MENUTUP MODAL
// ============================================

function closeModal(force = false) {

    if (isSubmitting && !force) {
        return;
    }

    elements.taskModal.hidden = true;
    elements.taskForm.reset();

    elements.formError.hidden = true;
}

// ============================================
// MENAMPILKAN ERROR FORM
// ============================================

function showFormError(message) {

    elements.formError.textContent = message;
    elements.formError.hidden = false;
}

// ============================================
// MENAMBAHKAN DAN MEMPERBARUI TUGAS
// ============================================

async function saveTask(event) {

    event.preventDefault();

    if (isSubmitting) {
        return;
    }

    const title = elements.titleInput.value.trim();

    if (title === "") {

        showFormError("Judul tugas wajib diisi.");

        elements.titleInput.focus();

        return;
    }

    if (title.length > 100) {

        showFormError("Judul maksimal 100 karakter.");

        return;
    }

    const id = elements.taskId.value;

    const taskData = {
        title: title,

        description: elements.descriptionInput.value.trim(),

        priority: elements.priorityInput.value,

        status: elements.statusInput.value,

        dueDate: elements.dueDateInput.value || null
    };

    const isEditing = id !== "";

    const url = isEditing
        ? `${API_URL}/${encodeURIComponent(id)}`
        : API_URL;

    const method = isEditing ? "PUT" : "POST";

    isSubmitting = true;

    elements.submitTaskButton.disabled = true;

    elements.submitTaskButton.textContent = "Menyimpan...";

    elements.formError.hidden = true;

    try {

        const result = await apiRequest(url, {
            method: method,
            body: JSON.stringify(taskData)
        });

        closeModal(true);

        showToast(
            result.message ||
            (isEditing
                ? "Tugas berhasil diperbarui."
                : "Tugas berhasil ditambahkan.")
        );

        await loadTasks();

    } catch (error) {

        showFormError(error.message);

    } finally {

        isSubmitting = false;

        elements.submitTaskButton.disabled = false;

        elements.submitTaskButton.textContent =
            isEditing ? "Perbarui Tugas" : "Simpan Tugas";
    }
}

// ============================================
// MENGHAPUS TUGAS
// ============================================

async function deleteTask(id) {

    const task = tasks.find(
        item => Number(item.id) === Number(id)
    );

    if (!task) {
        showToast("Data tugas tidak ditemukan.", "error");
        return;
    }

    const confirmed = confirm(
        `Apakah Anda yakin ingin menghapus tugas "${task.title}"?`
    );

    if (!confirmed) {
        return;
    }

    try {

        const result = await apiRequest(
            `${API_URL}/${encodeURIComponent(id)}`,
            {
                method: "DELETE"
            }
        );

        showToast(
            result.message || "Tugas berhasil dihapus."
        );

        await loadTasks();

    } catch (error) {

        showToast(error.message, "error");
    }
}

// ============================================
// EVENT TOMBOL TAMBAH
// ============================================

document.getElementById("addTaskBtn")
    .addEventListener("click", () => {

        openModal();
    });

document.getElementById("emptyAddBtn")
    .addEventListener("click", () => {

        openModal();
    });

// ============================================
// EVENT TOMBOL TUTUP MODAL
// ============================================

document.getElementById("closeModal")
    .addEventListener("click", closeModal);

document.getElementById("cancelModal")
    .addEventListener("click", closeModal);

// Klik area luar modal untuk menutup
elements.taskModal.addEventListener("click", event => {

    if (event.target === elements.taskModal) {
        closeModal();
    }
});

// Menutup modal menggunakan tombol Escape
document.addEventListener("keydown", event => {

    if (
        event.key === "Escape" &&
        !elements.taskModal.hidden
    ) {
        closeModal();
    }
});

// ============================================
// EVENT FORM
// ============================================

elements.taskForm.addEventListener(
    "submit",
    saveTask
);

// ============================================
// EVENT SEARCH
// ============================================

elements.searchInput.addEventListener("input", () => {

    renderTasks();
});

// ============================================
// EVENT FILTER STATUS
// ============================================

elements.statusFilter.addEventListener("change", () => {

    renderTasks();
});

// ============================================
// EVENT AKSI EDIT DAN DELETE
// ============================================

elements.taskList.addEventListener("click", event => {

    const button = event.target.closest("[data-action]");

    if (!button) {
        return;
    }

    const id = Number(button.dataset.id);

    const action = button.dataset.action;

    if (!Number.isSafeInteger(id) || id <= 0) {
        showToast("ID tugas tidak valid.", "error");
        return;
    }

    if (action === "edit") {

        const task = tasks.find(
            item => Number(item.id) === id
        );

        if (task) {
            openModal(task);
        } else {
            showToast("Data tugas tidak ditemukan.", "error");
        }
    }

    if (action === "delete") {

        deleteTask(id);
    }
});

// ============================================
// EVENT REFRESH
// ============================================

document.getElementById("refreshBtn")
    .addEventListener("click", async () => {

        await loadTasks();

        showToast("Data tugas berhasil diperbarui.");
    });

// ============================================
// MENJALANKAN APLIKASI
// ============================================

document.addEventListener("DOMContentLoaded", () => {

    loadTasks();
});
