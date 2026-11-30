
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Manager - Dashboard</title>

    <meta name="description" content="Aplikasi manajemen tugas harian sederhana">

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">✓</div>
                <div>
                    <h2>Task Manager</h2>
                    <span>Manage your daily tasks</span>
                </div>
            </div>

            <div class="sidebar-menu">

                <p class="menu-label">MENU UTAMA</p>

                <a href="/" class="menu-item active">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="#task-section" class="menu-item">
                    <span>☷</span>
                    Semua Tugas
                </a>

            </div>

            <div class="sidebar-footer">
                <div class="user-avatar">I</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Task Manager</span>
                </div>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- HEADER -->
            <header class="topbar">

                <div>
                    <h1>Dashboard</h1>
                    <p>Kelola aktivitas dan tugas harian Anda.</p>
                </div>

                <div class="topbar-actions">

                    <button type="button" id="refreshBtn" class="btn-secondary">
                        ↻ Refresh
                    </button>

                    <button type="button" id="addTaskBtn" class="btn-primary">
                        + Tambah Tugas
                    </button>

                </div>

            </header>

            <!-- STATISTICS -->
            <section class="statistics-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">☷</div>
                    <div>
                        <p>Total Tugas</p>
                        <h2 id="statTotal">0</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">◷</div>
                    <div>
                        <p>Belum Dikerjakan</p>
                        <h2 id="statTodo">0</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">↻</div>
                    <div>
                        <p>Sedang Dikerjakan</p>
                        <h2 id="statProgress">0</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <p>Tugas Selesai</p>
                        <h2 id="statCompleted">0</h2>
                    </div>
                </div>

            </section>

            <!-- COMPLETION PROGRESS -->
            <section class="progress-card">

                <div class="progress-info">
                    <div>
                        <h3>Progress Pengerjaan</h3>
                        <p>Persentase tugas yang telah diselesaikan.</p>
                    </div>

                    <strong id="completionRate">0%</strong>
                </div>

                <div class="progress-track">
                    <div id="completionBar" class="progress-bar"></div>
                </div>

            </section>

            <!-- TASK SECTION -->
            <section class="task-section" id="task-section">

                <div class="section-heading">
                    <div>
                        <h2>Daftar Tugas</h2>
                        <p>Kelola dan pantau seluruh aktivitas Anda.</p>
                    </div>
                </div>

                <!-- SEARCH AND FILTER -->
                <div class="toolbar">

                    <div class="search-box">
                        <span>⌕</span>
                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Cari nama tugas..."
                        >
                    </div>

                    <select id="statusFilter">
                        <option value="Semua">Semua Status</option>
                        <option value="To Do">To Do</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>

                </div>

                <!-- TASK TABLE -->
                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA TUGAS</th>
                                <th>PRIORITAS</th>
                                <th>DEADLINE</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody id="taskList">

                            <tr>
                                <td colspan="6" class="loading-cell">
                                    Memuat data tugas...
                                </td>
                            </tr>

                        </tbody>

                    </table>

                    <div id="emptyState" class="empty-state" hidden>
                        <div class="empty-icon">☷</div>
                        <h3>Belum Ada Tugas</h3>
                        <p>Tambahkan tugas pertama Anda untuk memulai.</p>

                        <button type="button" id="emptyAddBtn" class="btn-primary">
                            + Tambah Tugas
                        </button>
                    </div>

                </div>

            </section>

            <footer class="page-footer">
                Task Manager &copy; 2026. Aplikasi Manajemen Tugas Harian.
            </footer>

        </main>

    </div>

    <!-- MODAL FORM TUGAS -->
    <div id="taskModal" class="modal-overlay" hidden>

        <div class="modal">

            <div class="modal-header">

                <div>
                    <h2 id="modalTitle">Tambah Tugas</h2>
                    <p>Lengkapi informasi tugas berikut.</p>
                </div>

                <button type="button" id="closeModal" class="close-btn">
                    &times;
                </button>

            </div>

            <form id="taskForm">

                <input type="hidden" id="taskId">

                <div class="form-group">
                    <label for="titleInput">Nama Tugas *</label>

                    <input
                        type="text"
                        id="titleInput"
                        maxlength="100"
                        placeholder="Masukkan nama tugas"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="descriptionInput">Deskripsi</label>

                    <textarea
                        id="descriptionInput"
                        rows="3"
                        placeholder="Masukkan deskripsi tugas"
                    ></textarea>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="priorityInput">Prioritas</label>

                        <select id="priorityInput">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="statusInput">Status</label>

                        <select id="statusInput">
                            <option value="To Do">To Do</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="dueDateInput">Deadline</label>

                    <input
                        type="date"
                        id="dueDateInput"
                    >
                </div>

                <div id="formError" class="form-error" hidden></div>

                <div class="modal-actions">

                    <button type="button" id="cancelModal" class="btn-secondary">
                        Batal
                    </button>

                    <button type="submit" id="submitTaskButton" class="btn-primary">
                        Simpan Tugas
                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- NOTIFICATION -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- JAVASCRIPT -->
    <script src="/assets/js/app.js"></script>

</body>
</html>
