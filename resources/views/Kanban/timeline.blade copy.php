<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Timeline Gantt</title>
    {{-- Library & CSS Utama --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.css">
    <script src="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.min.js"></script>

    {{-- Menggunakan CSS yang sama dengan Kanban untuk konsistensi --}}
    <link rel="stylesheet" href="{{ asset('css/kanban.css') }}">
    <style>
        /* Penyesuaian layout untuk sidebar */
        .content-wrapper {
            padding-left: 10px;
            /* Lebar sidebar */
        }

        .gantt-container {
            padding: 10px 0;
            overflow: auto;
        }

        .gantt .bar-progress {
            fill: #3b82f6;
        }

        .gantt .bar-label {
            font-size: 14px;
            font-weight: 500;
        }

        .gantt .bar-wrapper.read-only .bar,
        .gantt .bar-wrapper.read-only .handle {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .gantt .bar-wrapper.read-only .bar-progress {
            fill: #a0aec0;
        }

        .gantt .today-highlight {
            fill: #fef3c7;
            /* Warna kuning lembut untuk hari ini */
        }

        /* Navigasi Header & Dropdown */
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-toggle .icon {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .dropdown-toggle .arrow {
            width: 12px;
            height: 12px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.1);
            z-index: 10;
            border-radius: 6px;
            padding: 4px 0;
            right: 0;
            border: 1px solid var(--border-color);
        }

        .dropdown-menu a {
            color: var(--text-dark);
            padding: 8px 12px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .dropdown-menu a:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu a .icon {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .dropdown.show .dropdown-menu {
            display: block;
        }
    </style>
</head>

<body>
    <div class="top-navbar">
        <h1 class="navbar-title">Timeline</h1>
    </div>
    <div class="app-container">
        {{-- Sidebar dari Kanban --}}
        <div class="sidebar">
            <h2 class="sidebar-header">Boards</h2>
            <nav class="sidebar-nav" id="sidebar-nav">
                <a href="#" class="sidebar-nav-item create-board">+ Create Board</a>
            </nav>
        </div>

        <div class="content-wrapper">
            <div class="content-header">
                <h2 class="board-title" id="board-title">Loading...</h2>

            </div>
            <div class="header-actions">

                {{-- Dropdown Pindah View --}}
                <div class="dropdown" id="view-switcher-dropdown">
                    <button class="btn btn-primary dropdown-toggle">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Timeline</span>
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="dropdown-menu">
                        <a href="{{ route('kanban.view') }}">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            Board
                        </a>
                        <a href="{{ route('timeline.view') }}">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                </rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            Timeline
                        </a>
                    </div>
                </div>

                {{-- Dropdown Skala Waktu --}}
                <div class="dropdown" id="view-mode-dropdown">
                    <button class="btn btn-secondary dropdown-toggle">
                        <span>Week</span>
                        <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="dropdown-menu">
                        <a href="#" data-view-mode="Day">Day</a>
                        <a href="#" data-view-mode="Week">Week</a>
                        <a href="#" data-view-mode="Month">Month</a>
                    </div>
                </div>

                <button id="jump-today" class="btn btn-secondary">Today</button>
            </div>
            <div class="main-content">
                <div class="gantt-container" id="gantt-container">
                    <svg id="gantt-chart"></svg>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- GLOBAL STATE & CONFIG ---
        const USER = {
            role: '{{ Auth::user()->role }}',
            division: '{{ Auth::user()->division }}',
            name: '{{ Auth::user()->name }}'
        };

        let gantt;
        let appState = {
            boards: [],
            activeBoardId: null
        };

        // --- API HELPER ---
        const api = {
            async request(method, url, data = null) {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                };
                if (data) {
                    options.body = JSON.stringify(data);
                }
                const response = await fetch(url, options);
                if (!response.ok) {
                    const errorData = await response.json();
                    console.error('API Error:', errorData);
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            },
            get(url) {
                return this.request('GET', url);
            },
            put(url, data) {
                return this.request('PUT', url, data);
            }
        };

        // --- INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', initializeApp);

        async function initializeApp() {
            setupEventListeners();
            if (USER.role !== 'Manajer') {
                document.querySelector('.create-board').style.display = 'none';
            }
            try {
                appState.boards = await api.get('/api/boards');
                renderSidebar();

                const lastBoardId = localStorage.getItem('lastActiveBoardId') || (appState.boards[0]?.id);
                if (lastBoardId) {
                    await switchBoard(lastBoardId);
                } else {
                    document.getElementById('board-title').textContent = "Buat board baru untuk memulai.";
                    document.getElementById('gantt-container').innerHTML =
                        '<p style="text-align:center; padding: 20px;">Silakan pilih atau buat board di sidebar.</p>';
                }
            } catch (error) {
                console.error("Initialization failed:", error);
                document.getElementById('board-title').textContent = "Error loading data.";
            }
        }

        async function switchBoard(boardId) {
            if (!boardId) return;
            appState.activeBoardId = boardId;
            localStorage.setItem('lastActiveBoardId', boardId);

            // Highlight active board in sidebar
            document.querySelectorAll('#sidebar-nav .sidebar-nav-item').forEach(link => {
                link.classList.remove('active');
            });

            // --- FIX START ---
            // Menggunakan data-attribute selector yang lebih andal dan menambahkan safety check
            const activeLink = document.querySelector(`#sidebar-nav a[data-board-id="${boardId}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }
            // --- FIX END ---

            try {
                const boardData = await api.get(`/api/boards/${boardId}/full`);
                document.getElementById('board-title').textContent = boardData.name;
                const tasks = transformDataForGantt(boardData.data);
                renderGanttChart(tasks);
            } catch (error) {
                console.error(`Failed to load board ${boardId}:`, error);
                document.getElementById('board-title').textContent = "Error memuat board.";
            }
        }

        function renderSidebar() {
            const nav = document.getElementById('sidebar-nav');
            nav.querySelectorAll('.sidebar-nav-item:not(.create-board)').forEach(el => el.remove());
            appState.boards.forEach(board => {
                const link = document.createElement('a');
                link.href = "#";
                link.className = `sidebar-nav-item`;
                link.textContent = board.name;

                // --- FIX --- Menambahkan data-attribute untuk identifikasi
                link.dataset.boardId = board.id;

                link.setAttribute('onclick', `event.preventDefault(); switchBoard('${board.id}')`);
                nav.appendChild(link);
            });
        }


        // --- DATA TRANSFORMATION ---
        function transformDataForGantt(data) {
            const tasks = [];
            (data.divisions || []).forEach(division => {
                (division.lists || []).forEach(list => {
                    (list.cards || []).forEach(card => {
                        if (card.start_date) {
                            tasks.push({
                                id: card.id,
                                name: card.title,
                                start: card.start_date,
                                end: card.due_date || card.start_date,
                                progress: card.progress || 0,
                                dependencies: '',
                                custom_class: (USER.role !== 'Manajer' && division
                                    .division !== USER.division) ? 'read-only' : '',
                                division: division.division,
                                members: card.members || [],
                                labels: card.labels || []
                            });
                        }
                    });
                });
            });
            return tasks;
        }

        // --- GANTT CHART RENDERING & LOGIC ---
        function renderGanttChart(tasks) {
            const container = document.getElementById('gantt-container');
            container.innerHTML = '<svg id="gantt-chart"></svg>';

            if (!tasks.length) {
                container.innerHTML =
                    '<p style="text-align:center; padding: 20px;">Tidak ada task dengan tanggal untuk ditampilkan di timeline.</p>';
                return;
            }
            gantt = new Gantt("#gantt-chart", tasks, {
                header_height: 50,
                column_width: 30,
                step: 24,
                view_modes: ['Day', 'Week', 'Month'],
                bar_height: 25,
                bar_corner_radius: 5,
                arrow_curve: 5,
                padding: 18,
                view_mode: 'Week',
                date_format: 'YYYY-MM-DD',
                custom_popup_html: function(task) {
                    const members = (task.members || []).map(m => m.name).join(', ') || 'N/A';
                    return `<div class="gantt-popup"><h4>${task.name}</h4><p><strong>Division:</strong> ${task.division}</p><p><strong>PIC:</strong> ${members}</p><p><strong>Progress:</strong> ${task.progress}%</p></div>`;
                },
                on_date_change: function(task, start, end) {
                    if (task.custom_class === 'read-only') {
                        console.log("Unauthorized: Anda tidak bisa mengubah task dari divisi lain.");
                        switchBoard(appState.activeBoardId);
                        return;
                    }
                    const startDate = new Date(start).toISOString().slice(0, 10);
                    const endDate = new Date(end).toISOString().slice(0, 10);
                    updateTask(task.id, {
                        start_date: startDate,
                        due_date: endDate
                    });
                },
                on_progress_change: function(task, progress) {
                    if (task.custom_class === 'read-only') {
                        console.log("Unauthorized: Anda tidak bisa mengubah progress dari divisi lain.");
                        switchBoard(appState.activeBoardId);
                        return;
                    }
                    updateTask(task.id, {
                        progress: progress
                    });
                },
            });
            document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = 'Week';
        }

        // --- EVENT LISTENERS FOR CONTROLS ---
        function setupEventListeners() {
            window.addEventListener('click', function(e) {
                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });
            });

            document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const parentDropdown = this.closest('.dropdown');
                    const wasOpen = parentDropdown.classList.contains('show');
                    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
                    if (!wasOpen) {
                        parentDropdown.classList.add('show');
                    }
                });
            });

            document.querySelectorAll('#view-mode-dropdown .dropdown-menu a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const mode = this.dataset.viewMode;
                    if (gantt) gantt.change_view_mode(mode);
                    document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = mode;
                    this.closest('.dropdown').classList.remove('show');
                });
            });

            document.getElementById('jump-today').addEventListener('click', () => {
                if (!gantt) return;

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                const ganttStartDate = new Date(gantt.gantt_start);
                const timeDiff = today.getTime() - ganttStartDate.getTime();
                const daysDiff = timeDiff / (1000 * 3600 * 24);

                let scroll_pos = 0;

                if (gantt.view_is('Day')) {
                    scroll_pos = (daysDiff * gantt.options.column_width) - (gantt.options.column_width * 5);
                } else if (gantt.view_is('Week')) {
                    scroll_pos = (daysDiff / 7 * gantt.options.column_width) - (gantt.options.column_width * 2);
                } else if (gantt.view_is('Month')) {
                    scroll_pos = (daysDiff / 30 * gantt.options.column_width) - (gantt.options.column_width);
                }

                const container = document.getElementById('gantt-container');
                container.scrollTo({
                    left: scroll_pos < 0 ? 0 : scroll_pos,
                    behavior: 'smooth'
                });
            });
        }

        // --- API CALL FOR UPDATES ---
        async function updateTask(cardId, data) {
            try {
                await api.put(`/api/boards/${appState.activeBoardId}/cards/${cardId}`, data);
                console.log(`Task ${cardId} updated successfully.`);
            } catch (error) {
                alert('Gagal menyimpan perubahan. Memuat ulang data...');
                switchBoard(appState.activeBoardId);
            }
        }
    </script>
</body>

</html>