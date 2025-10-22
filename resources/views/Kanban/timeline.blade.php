@extends('Kanban.app')

@section('title', 'Timeline Gantt')
@section('navbar-title', 'Timeline')

@push('styles')
    {{-- Library & CSS khusus untuk Timeline --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.css">
    <script src="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.min.js"></script>
    <style>
        .content-wrapper {
            padding-left: 10px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            height: calc(100vh - 50px);
        }

        .main-content {
            flex-grow: 1;
            overflow: hidden;
        }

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
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .task-table-container::-webkit-scrollbar {
            display: none;
        }

        .gantt-container-wrapper {
            flex-grow: 1;
            overflow-y: auto;
        }

        .gantt-container {
            overflow: visible;
            position: relative;
        }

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
            box-sizing: border-box;
            vertical-align: middle;
            font-size: 14px;
        }

        .task-table th {
            font-weight: bold;
            text-align: center;
            padding: 20px 12px;
        }

        .task-table .division-cell {
            font-weight: bold;
            background-color: #fafafa;
            text-align: center;
            padding: 0 12px;
        }

        .task-table tr.task-row td {
            padding: 3px 12px;
        }

        .task-description-cell {
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .task-table .activity-cell {
            display: flex;
            align-items: center;
        }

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

        .status-in-progress {
            background-color: #3b82f6;
        }

        .status-done {
            background-color: #22c55e;
        }

        .status-indicator-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .custom-tooltip {
            position: absolute;
            bottom: 125%;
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

        .gantt .grid-header .weekend {
            fill: #f5f5f5;
        }

        .gantt .grid-row .weekend {
            fill: url(#pattern-stripes);
        }

        .gantt .today-highlight {
            fill: #fef3c7;
        }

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
            flex-grow: 1;
        }

        .target-line-label {
            background-color: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 5px;
            border-radius: 4px;
            white-space: nowrap;
            position: absolute;
            top: 25px;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: all;
        }

        .gantt .bar-wrapper[data-id="project_deadline"] {
            display: none;
        }

        .gantt .bar-wrapper.read-only .bar,
        .gantt .bar-wrapper.read-only .handle {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .gantt .bar-progress {
            fill: #3b82f6;
        }

        .gantt .bar-wrapper.read-only .bar-progress {
            fill: #a0aec0;
        }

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
            opacity: 1;
            visibility: visible;
        }
    </style>
@endpush

@section('content')
    <svg style="width:0;height:0;position:absolute;">
        <defs>
            <pattern id="pattern-stripes" width="8" height="8" patternUnits="userSpaceOnUse"
                patternTransform="rotate(45)">
                <rect width="4" height="8" fill="#000000" fill-opacity="0.07"></rect>
            </pattern>
        </defs>
    </svg>
    <div id="custom-notification" class="custom-notification"></div>
    <div class="content-header">
        <h2 class="board-title" id="board-title">Loading...</h2>
    </div>
    <div class="header-actions">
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
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Timeline
                </a>
            </div>
        </div>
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
            <div class="task-table-container" id="task-table-container"></div>
            <div class="gantt-container-wrapper" id="gantt-container-wrapper">
                <div class="gantt-container" id="gantt-container">
                    <svg id="gantt-chart"></svg>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const ROUTES = {
            boards_index: '{{ route('api.boards.index') }}',
            board_show_full: '{{ route('api.boards.show.full', ['id' => ':id']) }}',
            card_update: '{{ route('api.boards.cards.update', ['board' => ':board', 'cardId' => ':cardId']) }}',
            kanban_view: '{{ route('kanban.view', ['board_id' => ':id']) }}',
            timeline_view: '{{ route('timeline.view', ['board_id' => ':id']) }}',
        };
        const USER = {
            role: '{{ Auth::user()->role }}',
            division: '{{ Auth::user()->division }}',
            name: '{{ Auth::user()->name }}'
        };
        const initialBoardId = '{{ $board_id ?? null }}';
        let gantt;
        let pollingInterval = null; // [BARU] Untuk menyimpan interval polling
        let appState = {
            boards: [],
            activeBoardId: null,
            activeBoardData: null
        };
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
        document.addEventListener('DOMContentLoaded', initializeApp);
        async function initializeApp() {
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
                const boardToLoad = initialBoardId || localStorage.getItem('lastActiveBoardId') || (appState.boards[0]
                    ?.id);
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

        // [BARU] Fungsi untuk menghentikan polling data
        function stopPolling() {
            if (pollingInterval) {
                clearInterval(pollingInterval);
                pollingInterval = null;
            }
        }

        // [BARU] Fungsi untuk memulai polling data (memeriksa pembaruan)
        function startPolling() {
            stopPolling();
            pollingInterval = setInterval(async () => {
                if (!appState.activeBoardId) return;

                // Pada timeline, kita bisa langsung update tanpa banyak cek, 
                // karena interaksinya tidak sekompleks Kanban drag-and-drop.
                try {
                    const url = ROUTES.board_show_full.replace(':id', appState.activeBoardId);
                    const latestBoardData = await api.get(url);

                    if (JSON.stringify(appState.activeBoardData.data) !== JSON.stringify(latestBoardData
                            .data)) {
                        console.log('Timeline data has changed, re-rendering.');
                        appState.activeBoardData = latestBoardData;
                        renderGanttChart(appState.activeBoardData.data);
                    }
                } catch (error) {
                    console.error('Error polling for timeline updates:', error);
                    stopPolling(); // Hentikan jika ada error
                }
            }, 10000); // Periksa pembaruan setiap 10 detik
        }


        function updateViewSwitcherLinks() {
            if (appState.activeBoardId) {
                const kanbanLink = document.getElementById('kanban-view-link');
                const timelineLink = document.getElementById('timeline-view-link');
                if (kanbanLink) {
                    kanbanLink.href = ROUTES.kanban_view.replace(':id', appState.activeBoardId);
                }
                if (timelineLink) {
                    timelineLink.href = ROUTES.timeline_view.replace(':id', appState.activeBoardId);
                }
            }
        }
        async function switchBoard(boardId) {
            stopPolling(); // [DIUBAH] Hentikan polling saat berpindah board
            if (!boardId) return;
            appState.activeBoardId = boardId;
            localStorage.setItem('lastActiveBoardId', boardId);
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
                appState.activeBoardData = boardData;
                document.getElementById('board-title').textContent = boardData.name;
                renderGanttChart(boardData.data);
                updateViewSwitcherLinks();
                startPolling(); // [DIUBAH] Mulai polling untuk board yang baru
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

        function prepareGanttTasks(boardData) {
            const tasks = [];
            (boardData.divisions || []).forEach(division => {
                division.lists.forEach(list => {
                    list.cards.forEach(card => {
                        if (card.start_date) {
                            let custom_classes = [];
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
                                custom_class: custom_classes.join(' '),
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

        function renderTaskTable(divisions) {
            const container = document.getElementById('task-table-container');
            let tableHtml =
                `<table class="task-table"><thead><tr><th style="width:15%;">Divisi</th><th style="width:5%;">No</th><th>Activity</th><th style="width:7%;">Qty</th><th style="width:7%;">Unit</th><th style="width:7%;">Day</th><th style="width:10%;">PIC</th><th style="width:8%;">Percent Complete</th><th style="width: 250px;">Deskripsi</th></tr></thead><tbody>`;
            if (!divisions || divisions.length === 0) {
                tableHtml += `<tr><td colspan="9" style="text-align:center;">Tidak ada data.</td></tr>`;
            } else {
                divisions.forEach((division) => {
                    const allVisibleCards = [];
                    division.lists.forEach(list => {
                        list.cards.forEach(card => {
                            if (card.start_date) {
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
                        const statusIndicatorHtml =
                            `<div class="status-indicator-wrapper"><span class="status-indicator ${statusIndicatorClass}"></span><span class="custom-tooltip">${statusText}</span></div>`;
                        const members = (card.members || []).map(m => m.name).join(', ') || '';
                        const startDate = new Date(card.start_date);
                        const endDate = new Date(card.due_date || card.start_date);
                        const diffDays = Math.ceil(Math.abs(endDate - startDate) / (1000 * 60 * 60 * 24)) +
                            1;
                        tableHtml += `<tr class="task-row" data-card-id="${card.id}">`;
                        if (isFirstRowOfDivision) {
                            tableHtml +=
                                `<td class="division-cell" rowspan="${allVisibleCards.length}">${division.division}</td>`;
                            isFirstRowOfDivision = false;
                        }
                        tableHtml += `<td style="text-align:center;">${cardIndex + 1}</td>`;
                        tableHtml += `<td class="activity-cell">${statusIndicatorHtml}${card.title}</td>`;
                        tableHtml +=
                            `<td>${card.qty || ''}</td><td>${card.unit || ''}</td><td>${diffDays}</td><td class="task-description-cell">${members}</td>`;
                        tableHtml += `<td style="text-align:center;">${card.progress || 0}%</td>`;
                        tableHtml +=
                            `<td class="task-description-cell" title="${card.description || ''}">${card.description || ''}</td></tr>`;
                    });
                });
            }
            tableHtml += `</tbody></table>`;
            container.innerHTML = tableHtml;
        }

        function drawTargetLine(targetDateString) {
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
                return;
            }
            const ganttContainer = document.getElementById('gantt-container');
            const svgElement = document.getElementById('gantt-chart');
            if (ganttContainer && svgElement) {
                const lineContainer = document.createElement('div');
                lineContainer.classList.add('target-line-container');
                const label = document.createElement('div');
                label.classList.add('target-line-label');
                label.textContent = 'LIVE PROJECT';
                label.title = `Target Live Project: ${targetDateString.split(' ')[0]}`;
                const line = document.createElement('div');
                line.classList.add('target-line');
                lineContainer.appendChild(label);
                lineContainer.appendChild(line);
                lineContainer.style.left = `${x_pos}px`;
                lineContainer.style.height = `${svgElement.getBoundingClientRect().height + gantt.options.header_height}px`;
                ganttContainer.appendChild(lineContainer);
            }
        }

        function renderGanttChart(boardData) {
            const ganttContainer = document.getElementById('gantt-container');
            const tableContainer = document.getElementById('task-table-container');
            ganttContainer.innerHTML = '<svg id="gantt-chart"></svg>';
            tableContainer.innerHTML = '';
            const tasksForGantt = prepareGanttTasks(boardData);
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
                    tasksForGantt.push({
                        id: 'project_deadline',
                        name: '',
                        start: boardData.target_live_project.split(' ')[0],
                        end: boardData.target_live_project.split(' ')[0],
                        progress: 0,
                        dependencies: '',
                    });
                }
            }
            const displayableTasks = tasksForGantt.filter(t => t.id !== 'project_deadline');
            if (displayableTasks.length === 0) {
                ganttContainer.innerHTML =
                    '<p style="text-align:center; padding: 20px;">Tidak ada task dengan tanggal untuk ditampilkan di timeline.</p>';
                renderTaskTable([]);
                return;
            }
            renderTaskTable(boardData.divisions);
            gantt = new Gantt("#gantt-chart", tasksForGantt, {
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
                    if (task.id === 'project_deadline') return null;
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
            if (boardData.target_live_project) {
                setTimeout(() => drawTargetLine(boardData.target_live_project), 100);
            }
            document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = 'Week';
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

        function showNotification(message, duration = 4000) {
            const notification = document.getElementById('custom-notification');
            if (!notification) return;
            notification.textContent = message;
            notification.classList.add('show');
            setTimeout(() => {
                notification.classList.remove('show');
            }, duration);
        }

        function setupEventListeners() {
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
                        setTimeout(() => {
                            if (appState.activeBoardData?.data.target_live_project) {
                                drawTargetLine(appState.activeBoardData.data.target_live_project);
                            }
                        }, 100);
                    }
                    document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = mode;
                    this.closest('.dropdown').classList.remove('show');
                });
            });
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
                        return true;
                    }
                    return false;
                };
                if (findAndScrollToToday()) {
                    return;
                }
                if (!gantt.view_is('Day')) {
                    gantt.change_view_mode('Day');
                    document.querySelector('#view-mode-dropdown .dropdown-toggle span').textContent = 'Day';
                    setTimeout(() => {
                        if (appState.activeBoardData?.data.target_live_project) {
                            drawTargetLine(appState.activeBoardData.data.target_live_project);
                        }
                        if (!findAndScrollToToday()) {
                            showNotification("Tanggal hari ini berada di luar rentang proyek.", 4000);
                        }
                    }, 200);
                } else {
                    showNotification("Tanggal hari ini berada di luar rentang proyek.", 4000);
                }
            });
        }
        async function updateTask(cardId, data) {
            try {
                const url = ROUTES.card_update.replace(':board', appState.activeBoardId).replace(':cardId', cardId);
                await api.put(url, data);
                console.log(`Task ${cardId} updated successfully.`);
            } catch (error) {
                showNotification('Gagal menyimpan perubahan. Memuat ulang data...');
                setTimeout(() => switchBoard(appState.activeBoardId), 1500);
            }
        }
    </script>
@endpush
