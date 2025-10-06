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
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: calc(100vh - 50px);
            /* Adjust based on top-navbar height */
        }

        /* Navigasi Header & Dropdown */
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            padding-bottom: 10px;
        }

        /* Main content area styling */
        .main-content {
            flex-grow: 1;
            overflow: hidden;
        }

        /* New Grid Layout for Table and Gantt */
        .timeline-grid-container {
            display: flex;
            height: 100%;
            width: 100%;
            overflow-x: auto;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
        }

        .task-table-container {
            flex-shrink: 0;
            border-right: 1px solid #e0e0e0;
            overflow-y: auto;
            /* Allow scrolling */
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .task-table-container::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }

        .gantt-container-wrapper {
            flex-grow: 1;
            overflow-y: auto;
            /* This will be the main vertical scrollbar */
        }

        .gantt-container {
            overflow: visible;
            position: relative;
            /* [BARU] Diperlukan untuk garis penanda */
        }

        /* Custom Task Table */
        .task-table {
            border-collapse: collapse;
            table-layout: fixed;
        }

        .task-table thead {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: #f2f2f2;
        }

        .task-table th,
        .task-table td {
            border: 1px solid #ddd;
            white-space: nowrap;
            height: 43px;
            /* MUST MATCH GANTT ROW HEIGHT (bar_height + padding) */
            box-sizing: border-box;
            vertical-align: middle;
            font-size: 14px;
        }

        .task-table th {
            font-weight: bold;
            text-align: center;
            padding: 20px 12px;
            /* User request */
        }

        /* Styling for hierarchical view from user request */
        .task-table .division-cell {
            font-weight: bold;
            background-color: #fafafa;
            text-align: center;
            padding: 0 12px;
        }

        .task-table tr.task-row td {
            padding: 3px 12px;
            /* User request */
        }

        .task-description-cell {
            max-width: 250px;
            /* Atur lebar maksimum deskripsi */
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* [MODIFIKASI] Sel Activity untuk menampung ikon */
        .task-table .activity-cell {
            display: flex;
            align-items: center;
        }

        /* [BARU] Indikator status di tabel */
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 3px;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .status-todo {
            background-color: #94a3b8;
        }

        /* slate-400 */
        .status-in-progress {
            background-color: #3b82f6;
        }

        /* blue-500 */
        .status-done {
            background-color: #22c55e;
        }

        /* green-500 */

        /* --- [BARU] Style untuk Tooltip Kustom --- */
        .status-indicator-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .custom-tooltip {
            position: absolute;
            bottom: 125%;
            /* Posisikan di atas indikator */
            left: 50%;
            transform: translateX(-50%);
            background-color: #333;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 10;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.2s, visibility 0.2s;
        }

        .status-indicator-wrapper:hover .custom-tooltip {
            visibility: visible;
            opacity: 1;
        }

        /* --- Akhir Style Tooltip --- */


        /* Hide Frappe Gantt's default labels and placeholder bars */
        .gantt .bar-label {
            display: none;
        }

        .gantt .grid-header {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #ffffff;
        }

        .gantt .grid-background {
            position: relative;
        }

        /* [MODIFIKASI] Weekend Highlighting agar sesuai gambar */
        .gantt .grid-header .weekend {
            fill: #f5f5f5;
        }

        .gantt .grid-row .weekend {
            fill: url(#pattern-stripes);
        }

        .gantt .today-highlight {
            fill: #fef3c7;
        }

        /* [MODIFIKASI] Styling untuk garis penanda dan labelnya */
        .target-line-container {
            position: absolute;
            height: 100%;
            top: 0;
            z-index: 3;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .target-line {
            width: 2px;
            background-color: #ef4444;
            /* red-500 */
            flex-grow: 1;
        }

        .target-line-label {
            background-color: #ef4444;
            /* red-500 */
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 5px;
            border-radius: 4px;
            white-space: nowrap;
            position: absolute;
            top: 25px;
            /* Posisi vertikal di tengah header */
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: all;
            /* Izinkan hover */
        }

        /* [BARU] Sembunyikan task dummy untuk deadline */
        .gantt .bar-wrapper[data-id="project_deadline"] {
            display: none;
        }

        .gantt .bar-wrapper.read-only .bar,
        .gantt .bar-wrapper.read-only .handle {
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* --- [MODIFIKASI] Warna bar progress menjadi default --- */
        .gantt .bar-progress {
            fill: #3b82f6;
            /* blue-500 */
        }

        .gantt .bar-wrapper.read-only .bar-progress {
            fill: #a0aec0;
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

        /* --- [BARU] Style untuk Sidebar Collapsible --- */
        .sidebar-toggle-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--text-dark, #172b4d);
            margin-right: 10px;
            padding: 5px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle-btn:hover {
            background-color: rgba(9, 30, 66, 0.04);
        }

        .top-navbar {
            display: flex;
            /* Memastikan tombol dan judul sejajar */
            align-items: center;
        }

        .sidebar {
            transition: width 0.25s ease-in-out, padding 0.25s ease-in-out;
        }

        .app-container.sidebar-collapsed .sidebar {
            width: 0;
            padding-left: 0;
            padding-right: 0;
            overflow: hidden;
        }

        /* --- Akhir Style Baru --- */

        /* --- [BARU] Notifikasi Kustom --- */
        .custom-notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s, top 0.3s;
            font-size: 14px;
        }

        .custom-notification.show {
            top: 60px;
            /* Di bawah top-navbar */
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body>
    <!-- [BARU] Definisi pattern SVG untuk arsiran akhir pekan -->
    <svg style="width:0;height:0;position:absolute;">
        <defs>
            <pattern id="pattern-stripes" width="8" height="8" patternUnits="userSpaceOnUse"
                patternTransform="rotate(45)">
                <rect width="4" height="8" fill="#000000" fill-opacity="0.07"></rect>
            </pattern>
        </defs>
    </svg>

    <!-- [BARU] Container Notifikasi -->
    <div id="custom-notification" class="custom-notification"></div>

    <div class="top-navbar">
        <button id="sidebar-toggle" class="sidebar-toggle-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-menu">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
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
                        {{-- UPDATED: Menggunakan board_id saat render awal --}}
                        <a id="kanban-view-link" href="{{ route('kanban.view', ['board_id' => $board_id]) }}">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            Board
                        </a>
                        <a id="timeline-view-link" href="{{ route('timeline.view', ['board_id' => $board_id]) }}">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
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
                <div class="timeline-grid-container" id="timeline-grid-container">
                    <div class="task-table-container" id="task-table-container">
                        <!-- Tabel kustom akan dibuat di sini oleh JavaScript -->
                    </div>
                    <div class="gantt-container-wrapper" id="gantt-container-wrapper">
                        <div class="gantt-container" id="gantt-container">
                            <svg id="gantt-chart"></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- [PERBAIKAN] Mendefinisikan route URL di satu tempat ---
        const ROUTES = {
            boards_index: '{{ route('
            api.boards.index ') }}',
            board_show_full: '{{ route('
            api.boards.show.full ', ['
            id ' => ': id ']) }}',
            card_update: '{{ route('
            api.boards.cards.update ', ['
            board ' => ': board ', '
            cardId ' => ': cardId ']) }}',
            // UPDATED: Menambahkan template route untuk navigasi dinamis
            kanban_view: '{{ route('
            kanban.view ', ['
            board_id ' => ': id ']) }}',
            timeline_view: '{{ route('
            timeline.view ', ['
            board_id ' => ': id ']) }}',
        };

        // --- GLOBAL STATE & CONFIG ---
        const USER = {
            role: '{{ Auth::user()->role }}',
            division: '{{ Auth::user()->division }}',
            name: '{{ Auth::user()->name }}'
        };

        // NEW: Get initial board ID from the URL
        const initialBoardId = '{{ $board_id ?? null }}';

        let gantt;
        let appState = {
            boards: [],
            activeBoardId: null,
            activeBoardData: null // [BARU] Untuk menyimpan data board yang aktif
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
            // [MODIFIKASI] Cek state sidebar saat aplikasi dimuat
            if (localStorage.getItem('sidebarState') === 'collapsed') {
                document.querySelector('.app-container').classList.add('sidebar-collapsed');
            }

            setupEventListeners();
            if (USER.role !== 'Manajer') {
                document.querySelector('.create-board').style.display = 'none';
            }
            try {
                appState.boards = await api.get(ROUTES.boards_index);
                renderSidebar();

                // MODIFIED: Prioritize board ID from URL, then local storage, then first board
                const boardToLoad = initialBoardId || localStorage.getItem('lastActiveBoardId') || (appState
                    .boards[0]?.id);
                if (boardToLoad) {
                    await switchBoard(boardToLoad);
                } else {
                    document.getElementById('board-title').textContent = "Buat board baru untuk memulai.";
                    document.getElementById('timeline-grid-container').innerHTML =
                        '<p style="text-align:center; padding: 20px; width: 100%;">Silakan pilih atau buat board di sidebar.</p>';
                }
            } catch (error) {
                console.error("Initialization failed:", error);
                document.getElementById('board-title').textContent = "Error loading data.";
            }
        }

        // --- NEW: Function to update view switcher links ---
        function updateViewSwitcherLinks() {
            if (appState.activeBoardId) {
                const kanbanLink = document.getElementById('kanban-view-link');
                const timelineLink = document.getElementById('timeline-view-link');

                // UPDATED: Menggunakan template dari object ROUTES
                if (kanbanLink) {
                    kanbanLink.href = ROUTES.kanban_view.replace(':id', appState.activeBoardId);
                }
                if (timelineLink) {
                    timelineLink.href = ROUTES.timeline_view.replace(':id', appState.activeBoardId);
                }
            }
        }

        // MODIFIED: switchBoard to update URL
        async function switchBoard(boardId) {
            if (!boardId) return;
            appState.activeBoardId = boardId;
            localStorage.setItem('lastActiveBoardId', boardId);

            // UPDATED: Menggunakan URL relatif untuk pushState untuk menghindari error security
            const fullUrl = ROUTES.timeline_view.replace(':id', boardId);
            const relativeUrl = new URL(fullUrl, window.location.origin).pathname;

            if (window.location.pathname !== relativeUrl) {
                window.history.pushState({
                    path: relativeUrl
                }, '', relativeUrl);
            }


            document.querySelectorAll('#sidebar-nav .sidebar-nav-item').forEach(link => {
                link.classList.remove('active');
            });

            const activeLink = document.querySelector(`#sidebar-nav a[data-board-id="${boardId}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }

            try {
                const url = ROUTES.board_show_full.replace(':id', boardId);
                const boardData = await api.get(url);
                appState.activeBoardData = boardData; // [BARU] Simpan data board lengkap
                document.getElementById('board-title').textContent = boardData.name;
                renderGanttChart(boardData.data);
                updateViewSwitcherLinks(); // Call the new function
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
                link.dataset.boardId = board.id;
                link.setAttribute('onclick', `event.preventDefault(); switchBoard('${board.id}')`);
                nav.appendChild(link);
            });
        }

        // --- [MODIFIKASI] DATA TRANSFORMATION FOR GANTT (FLAT STRUCTURE) ---
        function prepareGanttTasks(boardData) {
            const tasks = [];

            (boardData.divisions || []).forEach(division => {
                division.lists.forEach(list => {
                    list.cards.forEach(card => {
                        if (card.start_date) {
                            let custom_classes = [];
                            // [PERUBAHAN] Aturan read-only sekarang berlaku untuk semua peran, termasuk manajer
                            if (division.division !== USER.division) {
                                custom_classes.push('read-only');
                            }

                            tasks.push({
                                id: card.id,
                                name: card.title,
                                start: card.start_date,
                                end: card.due_date || card.start_date,
                                progress: card.progress || 0,
                                dependencies: '',
                                custom_class: custom_classes.join(
                                    ' '),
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

        // --- [MODIFIKASI] RENDER CUSTOM TASK TABLE (DENGAN INDIKATOR STATUS & TOOLTIP) ---
        function renderTaskTable(divisions) {
            const container = document.getElementById('task-table-container');
            let tableHtml = `
                <table class="task-table">
                    <thead>
                        <tr>
                            <th style="width:15%;">Divisi</th>
                            <th style="width:5%;">No</th>
                            <th>Activity</th>
                            <th style="width:7%;">Qty</th>
                            <th style="width:7%;">Unit</th>
                            <th style="width:7%;">Day</th>
                            <th style="width:10%;">PIC</th>
                            <th style="width:8%;">Percent Complete</th>
                            <th style="width: 250px;">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            if (!divisions || divisions.length === 0) {
                tableHtml += `<tr><td colspan="9" style="text-align:center;">Tidak ada data.</td></tr>`;
            } else {
                divisions.forEach((division) => {
                    const allVisibleCards = [];
                    division.lists.forEach(list => {
                        list.cards.forEach(card => {
                            if (card.start_date) {
                                // Simpan objek dengan card dan judul listnya
                                allVisibleCards.push({
                                    card: card,
                                    listTitle: list.title
                                });
                            }
                        });
                    });

                    if (allVisibleCards.length === 0) return;

                    let isFirstRowOfDivision = true;

                    allVisibleCards.forEach((item, cardIndex) => {
                        const card = item.card;
                        const listTitle = item.listTitle;

                        // Tentukan kelas indikator status dan teks tooltip berdasarkan judul list
                        const listTitleLower = listTitle.toLowerCase();
                        let statusIndicatorClass = 'status-todo';
                        let statusText = 'To Do';
                        if (listTitleLower.includes('in progress')) {
                            statusIndicatorClass = 'status-in-progress';
                            statusText = 'In Progress';
                        } else if (listTitleLower.includes('done') || listTitleLower.includes('complete')) {
                            statusIndicatorClass = 'status-done';
                            statusText = 'Done';
                        }

                        // [MODIFIKASI] Ganti 'title' attribute dengan struktur tooltip kustom
                        const statusIndicatorHtml = `
                            <div class="status-indicator-wrapper">
                                <span class="status-indicator ${statusIndicatorClass}"></span>
                                <span class="custom-tooltip">${statusText}</span>
                            </div>`;


                        const members = (card.members || []).map(m => m.name).join(', ') || '';
                        const startDate = new Date(card.start_date);
                        const endDate = new Date(card.due_date || card.start_date);
                        const diffTime = Math.abs(endDate - startDate);
                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                        tableHtml += `<tr class="task-row" data-card-id="${card.id}">`;

                        if (isFirstRowOfDivision) {
                            tableHtml +=
                                `<td class="division-cell" rowspan="${allVisibleCards.length}">${division.division}</td>`;
                            isFirstRowOfDivision = false;
                        }

                        tableHtml += `<td style="text-align:center;">${cardIndex + 1}</td>`;
                        // Tambahkan indikator status ke sel Activity
                        tableHtml +=
                            `<td class="activity-cell">${statusIndicatorHtml}${card.title}</td>`;
                        tableHtml += `<td>${card.qty || ''}</td>`; // Qty
                        tableHtml += `<td>${card.unit || ''}</td>`; // Unit
                        tableHtml += `<td>${diffDays}</td>`;
                        tableHtml += `<td>${members}</td>`;
                        tableHtml += `<td style="text-align:center;">${card.progress || 0}%</td>`;
                        tableHtml +=
                            `<td class="task-description-cell" title="${card.description || ''}">${card.description || ''}</td>`;
                        tableHtml += `</tr>`;
                    });
                });
            }

            tableHtml += `</tbody></table>`;
            container.innerHTML = tableHtml;
        }


        // --- GANTT CHART RENDERING & LOGIC ---

        // [MODIFIKASI] Fungsi untuk menggambar garis penanda dan label
        function drawTargetLine(targetDateString) {
            // Hapus elemen yang sudah ada jika ada
            const existingContainer = document.querySelector('.target-line-container');
            if (existingContainer) {
                existingContainer.remove();
            }

            if (!gantt || !targetDateString) return;

            const targetDate = new Date(targetDateString.split(' ')[0]);
            targetDate.setHours(0, 0, 0, 0);

            const gantt_start_date = new Date(gantt.gantt_start);
            gantt_start_date.setHours(0, 0, 0, 0);

            const gantt_end_date = new Date(gantt.gantt_end);
            gantt_end_date.setHours(0, 0, 0, 0);

            // Jangan gambar jika target di luar rentang view
            if (targetDate < gantt_start_date || targetDate > gantt_end_date) {
                console.warn('Target live date is outside the current view range.');
                return;
            }

            const diff_in_days = (targetDate.getTime() - gantt_start_date.getTime()) / (1000 * 3600 * 24);

            let x_pos = 0;
            if (gantt.view_is('Day')) {
                x_pos = (diff_in_days * gantt.options.column_width);
            } else if (gantt.view_is('Week')) {
                x_pos = (diff_in_days / 7) * gantt.options.column_width;
            } else if (gantt.view_is('Month')) {
                x_pos = (diff_in_days / 30.44) * gantt.options.column_width;
            } else {
                return; // View mode tidak didukung
            }

            const ganttContainer = document.getElementById('gantt-container');
            const svgElement = document.getElementById('gantt-chart');

            if (ganttContainer && svgElement) {
                // Buat container untuk garis dan label
                const lineContainer = document.createElement('div');
                lineContainer.classList.add('target-line-container');

                // Buat label
                const label = document.createElement('div');
                label.classList.add('target-line-label');
                label.textContent = 'LIVE PROJECT';
                label.title = `Target Live Project: ${targetDateString.split(' ')[0]}`; // Tooltip

                // Buat garis
                const line = document.createElement('div');
                line.classList.add('target-line');

                // Susun elemen
                lineContainer.appendChild(label);
                lineContainer.appendChild(line);

                const svgComputedHeight = svgElement.getBoundingClientRect().height;
                lineContainer.style.left = `${x_pos}px`;
                // Tinggi container mencakup header dan grid
                lineContainer.style.height = `${svgComputedHeight + gantt.options.header_height}px`;

                ganttContainer.appendChild(lineContainer);
            }
        }


        function renderGanttChart(boardData) {
            const ganttContainer = document.getElementById('gantt-container');
            const tableContainer = document.getElementById('task-table-container');

            ganttContainer.innerHTML = '<svg id="gantt-chart"></svg>';
            tableContainer.innerHTML = '';

            const tasksForGantt = prepareGanttTasks(boardData);

            // [MODIFIKASI] Pastikan timeline mencakup tanggal target live project
            if (boardData.target_live_project) {
                const targetDate = new Date(boardData.target_live_project.split(' ')[0]);
                let max_task_date = new Date(0);

                tasksForGantt.forEach(t => {
                    const endDate = new Date(t.end);
                    if (endDate > max_task_date) {
                        max_task_date = endDate;
                    }
                });

                if (targetDate > max_task_date) {
                    // Tambahkan task dummy untuk memperpanjang timeline
                    tasksForGantt.push({
                        id: 'project_deadline',
                        name: '', // Tidak perlu nama
                        start: boardData.target_live_project.split(' ')[0],
                        end: boardData.target_live_project.split(' ')[0],
                        progress: 0,
                        dependencies: '',
                    });
                }
            }

            // [PERBAIKAN] Cek jika ada task yang bisa ditampilkan (bukan hanya task dummy)
            const displayableTasks = tasksForGantt.filter(t => t.id !== 'project_deadline');

            if (displayableTasks.length === 0) {
                ganttContainer.innerHTML =
                    '<p style="text-align:center; padding: 20px;">Tidak ada task dengan tanggal untuk ditampilkan di timeline.</p>';
                // Jika tidak ada task, render tabel kosong juga
                renderTaskTable([]);
                return;
            }

            // Render tabel hanya jika ada data nyata
            renderTaskTable(boardData.divisions);


            gantt = new Gantt("#gantt-chart", tasksForGantt, {
                header_height: 50,
                column_width: 30,
                step: 24,
                view_modes: ['Day', 'Week', 'Month'],
                bar_height: 25,
                bar_corner_radius: 5,
                arrow_curve: 5,
                padding: 18, // This + bar_height must match table row height
                view_mode: 'Week',
                date_format: 'YYYY-MM-DD',
                custom_popup_html: function(task) {
                    if (task.id === 'project_deadline') return null; // Jangan tampilkan popup untuk task dummy
                    const members = (task.members || []).map(m => m.name).join(', ') || 'N/A';
                    return `<div class="gantt-popup"><h4>${task.name}</h4><p><strong>Division:</strong> ${task.division}</p><p><strong>PIC:</strong> ${members}</p><p><strong>Progress:</strong> ${task.progress}%</p></div>`;
                },
                on_date_change: function(task, start, end) {
                    if (task.custom_class.includes('read-only')) {
                        gantt.refresh(tasksForGantt);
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
                    if (task.custom_class.includes('read-only')) {
                        gantt.refresh(tasksForGantt);
                        return;
                    }
                    updateTask(task.id, {
                        progress: progress
                    });
                },
            });

            // [BARU] Panggil fungsi untuk menggambar garis target project setelah gantt di-render
            if (boardData.target_live_project) {
                // Beri sedikit delay agar SVG selesai render dimensinya
                setTimeout(() => drawTargetLine(boardData.target_live_project), 100);
            }


            document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = 'Week';

            // --- SCROLL SYNCHRONIZATION ---
            const ganttWrapper = document.getElementById('gantt-container-wrapper');

            if (tableContainer && ganttWrapper) {
                let disableTableScrollListener = false;
                let disableGanttScrollListener = false;

                ganttWrapper.addEventListener('scroll', () => {
                    if (disableGanttScrollListener) return;
                    disableTableScrollListener = true;
                    tableContainer.scrollTop = ganttWrapper.scrollTop;
                });

                tableContainer.addEventListener('scroll', () => {
                    if (disableTableScrollListener) return;
                    disableGanttScrollListener = true;
                    ganttWrapper.scrollTop = tableContainer.scrollTop;
                });

                // Reset flag setelah delay singkat untuk mengizinkan scroll kembali
                let scrollTimeout;
                const onScrollEnd = () => {
                    clearTimeout(scrollTimeout);
                    scrollTimeout = setTimeout(() => {
                        disableGanttScrollListener = false;
                        disableTableScrollListener = false;
                    }, 150);
                };

                ganttWrapper.addEventListener('scroll', onScrollEnd);
                tableContainer.addEventListener('scroll', onScrollEnd);
            }
        }

        // --- [BARU] Helper Notifikasi Kustom ---
        function showNotification(message, duration = 4000) {
            const notification = document.getElementById('custom-notification');
            if (!notification) return;

            notification.textContent = message;
            notification.classList.add('show');

            setTimeout(() => {
                notification.classList.remove('show');
            }, duration);
        }

        // --- EVENT LISTENERS FOR CONTROLS ---
        function setupEventListeners() {
            // [MODIFIKASI] Listener untuk tombol toggle sidebar
            document.getElementById('sidebar-toggle').addEventListener('click', () => {
                const container = document.querySelector('.app-container');
                container.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarState', container.classList.contains('sidebar-collapsed') ?
                    'collapsed' : 'expanded');
            });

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
                    if (gantt) {
                        gantt.change_view_mode(mode);
                        // [BARU] Gambar ulang garis setelah view berubah
                        // Diberi sedikit delay untuk menunggu DOM update
                        setTimeout(() => {
                            if (appState.activeBoardData && appState.activeBoardData.data
                                .target_live_project) {
                                drawTargetLine(appState.activeBoardData.data.target_live_project);
                            }
                        }, 100);
                    }
                    document.querySelector('#view-mode-dropdown .dropdown-toggle span')
                        .textContent =
                        mode;
                    this.closest('.dropdown').classList.remove('show');
                });
            });

            // ========================================================================
            // === PERBAIKAN FINAL TOMBOL TODAY (v4 - Auto View Switch) ===
            // ========================================================================
            document.getElementById('jump-today').addEventListener('click', () => {
                if (!gantt) return;

                const findAndScrollToToday = () => {
                    const todayHighlight = document.querySelector('#gantt-chart .today-highlight');
                    if (todayHighlight) {
                        todayHighlight.scrollIntoView({
                            behavior: 'smooth',
                            inline: 'center',
                            block: 'nearest'
                        });
                        return true; // Ditemukan dan di-scroll
                    }
                    return false; // Tidak ditemukan
                };

                // 1. Coba langsung scroll di view saat ini
                if (findAndScrollToToday()) {
                    return; // Jika berhasil, selesai
                }

                // 2. Jika tidak ditemukan dan view BUKAN 'Day', coba ganti ke 'Day'
                //    Ini karena view 'Day' paling mungkin menampilkan penanda 'today'.
                if (!gantt.view_is('Day')) {
                    gantt.change_view_mode('Day');
                    document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = 'Day';

                    // Beri jeda singkat untuk chart me-render ulang DOM-nya
                    setTimeout(() => {
                        // Gambar ulang garis target jika ada, karena posisi bisa berubah
                        if (appState.activeBoardData && appState.activeBoardData.data.target_live_project) {
                            drawTargetLine(appState.activeBoardData.data.target_live_project);
                        }

                        // Coba scroll lagi setelah view diganti
                        if (!findAndScrollToToday()) {
                            // Jika masih gagal, berarti tanggal hari ini benar-benar di luar rentang proyek
                            showNotification(
                                "Tanggal hari ini berada di luar rentang proyek.",
                                4000);
                        }
                    }, 200); // Jeda 200ms
                } else {
                    // 3. Jika sudah di view 'Day' dan tetap tidak ditemukan, konfirmasi memang di luar rentang
                    showNotification(
                        "Tanggal hari ini berada di luar rentang proyek.",
                        4000);
                }
            });
            // ========================================================================
        }

        // --- API CALL FOR UPDATES ---
        async function updateTask(cardId, data) {
            try {
                const url = ROUTES.card_update
                    .replace(':board', appState.activeBoardId)
                    .replace(':cardId', cardId);
                await api.put(url, data);
                console.log(`Task ${cardId} updated successfully.`);
            } catch (error) {
                // [PENGGANTIAN ALERT] Menggunakan notifikasi kustom
                showNotification('Gagal menyimpan perubahan. Memuat ulang data...');
                setTimeout(() => switchBoard(appState.activeBoardId), 1500);
            }
        }
    </script>
</body>

</html>