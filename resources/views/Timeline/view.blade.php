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
        .gantt-container {
            padding: 20px;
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

        /* Navigasi */
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="top-navbar">
        <h1 class="navbar-title">Timeline</h1>
    </div>
    <div class="app-container">
        {{-- Sidebar bisa ditambahkan jika perlu, untuk saat ini disembunyikan agar fokus ke chart --}}
        <div class="content-wrapper" style="padding-left: 15px;">
            <div class="content-header">
                <h2 class="board-title" id="board-title">Loading...</h2>
                <div class="header-actions">
                    <div class="btn-group">
                        <a href="{{ route('kanban.view') }}" class="btn btn-secondary">Board</a>
                        <a href="{{ route('timeline.view') }}" class="btn btn-primary">Timeline</a>
                    </div>
                    <div class="btn-group">
                        <button id="view-day" class="btn btn-secondary">Day</button>
                        <button id="view-week" class="btn btn-secondary">Week</button>
                        <button id="view-month" class="btn btn-secondary">Month</button>
                    </div>
                    <button id="jump-today" class="btn btn-primary">Today</button>
                </div>
            </div>
            <div class="main-content">
                <div class="gantt-container">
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
        let activeBoardId = null;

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
        document.addEventListener('DOMContentLoaded', initializeTimeline);

        async function initializeTimeline() {
            activeBoardId = localStorage.getItem('lastActiveBoardId');
            if (!activeBoardId) {
                document.getElementById('board-title').textContent = "Pilih board di halaman Kanban terlebih dahulu.";
                return;
            }

            try {
                const boardData = await api.get(`/api/boards/${activeBoardId}/full`);
                document.getElementById('board-title').textContent = boardData.name;
                const tasks = transformDataForGantt(boardData.data);
                renderGanttChart(tasks);
                setupEventListeners();
            } catch (error) {
                console.error("Initialization failed:", error);
                document.getElementById('board-title').textContent = "Error loading data.";
            }
        }

        // --- DATA TRANSFORMATION ---
        function transformDataForGantt(data) {
            const tasks = [];
            data.divisions.forEach(division => {
                division.lists.forEach(list => {
                    list.cards.forEach(card => {
                        // Hanya tampilkan card yang punya start date
                        if (card.start_date) {
                            tasks.push({
                                id: card.id,
                                name: card.title,
                                start: card.start_date,
                                end: card.due_date || card
                                .start_date, // Jika due_date null, samakan dengan start_date
                                progress: card.progress || 0,
                                dependencies: '',
                                // Custom fields untuk logic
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
            if (!tasks.length) {
                document.querySelector('.gantt-container').innerHTML =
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
                    return `
                        <div class="gantt-popup">
                            <h4>${task.name}</h4>
                            <p><strong>Division:</strong> ${task.division}</p>
                            <p><strong>PIC:</strong> ${members}</p>
                            <p><strong>Progress:</strong> ${task.progress}%</p>
                        </div>
                    `;
                },

                // --- Event handler untuk sinkronisasi ---
                on_date_change: function(task, start, end) {
                    if (task.custom_class === 'read-only') {
                        console.log("Unauthorized: Anda tidak bisa mengubah task dari divisi lain.");
                        // Re-fetch data to revert visual change
                        initializeTimeline();
                        return;
                    }
                    console.log(`Date changed for ${task.name}: ${start} to ${end}`);
                    // Format tanggal agar sesuai dengan backend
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
                        initializeTimeline(); // Revert
                        return;
                    }
                    console.log(`Progress changed for ${task.name}: ${progress}%`);
                    updateTask(task.id, {
                        progress: progress
                    });
                },

                on_click: function(task) {
                    console.log(task);
                }
            });
        }

        // --- EVENT LISTENERS FOR CONTROLS ---
        function setupEventListeners() {
            document.getElementById('view-day').addEventListener('click', () => gantt.change_view_mode('Day'));
            document.getElementById('view-week').addEventListener('click', () => gantt.change_view_mode('Week'));
            document.getElementById('view-month').addEventListener('click', () => gantt.change_view_mode('Month'));

            document.getElementById('jump-today').addEventListener('click', () => {
                // Cara sederhana untuk 'jump to today' adalah set view mode ke hari ini
                // Ini akan me-refresh dan memfokuskan ke tanggal sekarang
                gantt.change_view_mode('Day');
            });
        }

        // --- API CALL FOR UPDATES ---
        async function updateTask(cardId, data) {
            try {
                await api.put(`/api/boards/${activeBoardId}/cards/${cardId}`, data);
                console.log(`Task ${cardId} updated successfully.`);
            } catch (error) {
                alert('Gagal menyimpan perubahan. Memuat ulang data...');
                initializeTimeline(); // Reload data jika gagal
            }
        }
    </script>
</body>

</html>
